<?php

namespace App\Http\Controllers;

use App\Models\Active_product;
use App\Models\Balance;
use App\Models\Commission;
use App\Models\Deposit;
use App\Models\Hisotry;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    protected $apiKey;
    protected $secretKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.monnify.api_key');
        $this->secretKey = config('services.monnify.secret_key');
        $this->baseUrl = config('services.monnify.base_url', 'https://api.monnify.com');
    }

    /**
     * Get Monnify access token with error handling
     */
    private function getMonnifyAccessToken()
    {
        // Check if credentials are configured
        if (!$this->apiKey || !$this->secretKey) {
            return [
                'success' => false,
                'error' => 'Monnify credentials are not configured. Please add MONNIFY_API_KEY and MONNIFY_SECRET_KEY to your .env file.'
            ];
        }

        try {
            $accessToken = Cache::remember('monnify_access_token', now()->addMinutes(50), function () {
                $authResponse = Http::withBasicAuth($this->apiKey, $this->secretKey)
                    ->post($this->baseUrl . '/api/v1/auth/login');

                if ($authResponse->successful()) {
                    return $authResponse['responseBody']['accessToken'] ?? null;
                }

                return null;
            });

            if (!$accessToken) {
                return [
                    'success' => false,
                    'error' => 'Failed to authenticate with Monnify API. Please check your credentials.'
                ];
            }

            return [
                'success' => true,
                'token' => $accessToken
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Error connecting to Monnify: ' . $e->getMessage()
            ];
        }
    }

    public function index()
    {
        $user = Auth::user();

        // Get balances
        $balances = Balance::where('user_id', $user->id)->get()->keyBy('type');

        // Get today's commissions
        $today = now()->toDateString();
        $commissions = Commission::where('user_id', $user->id)
            ->where('date', $today)
            ->get()
            ->groupBy('type');

        $investProfit = $commissions->get('invest', collect())->sum('amount');
        $referralProfit = $commissions->get('referral', collect())->sum('amount');

        // Get active products
        $activeProducts = Active_product::where('user_id', $user->id)->where('status', 'on')->get();

        // Calculate total daily earnings from all active products
        $totalDailyEarnings = $activeProducts->sum('daily');

        // Get the first active product for display (if any)
        $firstActiveProduct = $activeProducts->first();

        // Get last 7 days of earnings for chart
        $last7Days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dayEarnings = Commission::where('user_id', $user->id)
                ->where('date', $date)
                ->sum('amount');
            $last7Days->push([
                'date' => $date,
                'day' => now()->subDays($i)->format('D'),
                'earnings' => $dayEarnings
            ]);
        }

        return view('dashboard', compact('balances', 'investProfit', 'referralProfit', 'activeProducts', 'last7Days', 'totalDailyEarnings', 'firstActiveProduct'));
    }

    public function history()
    {
        $histories = Hisotry::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
        return view('history', compact('histories'));
    }
    public function invest()
    {
        return view('invest');
    }
    public function depositing()
    {
        return view('deposit');
    }

    public function profile()
    {
        return view('profile');
    }

    public function withdraw()
    {
        return view('withdraw');
    }

    public function verifyAccount(Request $request)
    {
        $request->validate([
            'account_number' => 'required|digits:10',
            'bank_code' => 'required',
            'bank_name' => 'required',
        ]);

        // Get access token
        $tokenResponse = $this->getMonnifyAccessToken();

        if (!$tokenResponse['success']) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $tokenResponse['error']], 400);
            }
            return back()->with('error', $tokenResponse['error']);
        }

        $accessToken = $tokenResponse['token'];

        // Verify account with Monnify
        try {
            $verifyResponse = Http::withToken($accessToken)
                ->get($this->baseUrl . '/api/v1/disbursements/account/validate', [
                    'accountNumber' => $request->account_number,
                    'bankCode'      => $request->bank_code,
                ]);

            if (!$verifyResponse->successful()) {
                $errorMsg = 'Account verification failed. Please check your account details and try again.';
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $errorMsg], 400);
                }
                return back()->with('error', $errorMsg);
            }

            $data = $verifyResponse->json();

            if (
                !isset($data['responseBody']['accountName']) ||
                empty($data['responseBody']['accountName'])
            ) {
                $errorMsg = 'Invalid bank account details';
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $errorMsg], 400);
                }
                return back()->with('error', $errorMsg);
            }

            // Store verified data in session
            session([
                'verified_account_name'   => $data['responseBody']['accountName'],
                'verified_account_number' => $request->account_number,
                'verified_bank_code'      => $request->bank_code,
                'verified_bank_name'      => $request->bank_name,
            ]);

            // Return JSON for AJAX requests
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Account verified successfully',
                    'account_name' => $data['responseBody']['accountName'],
                    'account_number' => $request->account_number,
                    'bank_code' => $request->bank_code,
                    'bank_name' => $request->bank_name,
                ]);
            }

            return back()->with('success', 'Account verified successfully');
        } catch (\Exception $e) {
            $errorMsg = 'Error verifying account: ' . $e->getMessage();
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 500);
            }
            return back()->with('error', $errorMsg);
        }
    }



    public function withdrawPost(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'account_number' => 'required|digits:10',
            'bank_code' => 'required|string',
            'bank_name' => 'required|string',
            'balance' => 'required|string',
            'account_name' => 'required|string',
        ]);
        if ($request->amount < 5000) {
            $errorMsg = 'Minimum withdraw amount is 5000 NGN';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 400);
            }
            return redirect()->back()->with('error', $errorMsg);
        }

        $user = User::where('id', '=', Auth::user()->id)->first();

        // Check balance based on selected balance type
        $balanceType = $request->balance;
        $availableBalance = 0;

        if ($balanceType === 'referral') {
            $availableBalance = $user->referral ?? 0;
        } elseif ($balanceType === 'main') {
            $availableBalance = $user->balance ?? 0;
        } else {
            $errorMsg = 'Invalid balance type selected';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 400);
            }
            return redirect()->back()->with('error', $errorMsg);
        }

        if ($request->amount > $availableBalance) {
            $errorMsg = 'Insufficient Balance';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 400);
            }
            return redirect()->back()->with('error', $errorMsg);
        }

        // Deduct amount from user's balance based on type
        if ($balanceType === 'referral') {
            $user->referral = $user->referral - $request->amount;
        } elseif ($balanceType === 'main') {
            $user->balance = $user->balance - $request->amount;
        }
        $user->save();

        // Create withdrawal history with verified bank details
        Hisotry::create([
            'user_id' => Auth::user()->id,
            'action' => 'Withdraw',
            'amount' => $request->amount,
            'type' => 'withdraw',
            'date' => now()->toDateString(),
            'status' => 'pending',
            'balance' => $balanceType,
            'transaction_id' => 'WDL' . time() . 'VST',
            'account_number' => $request->account_number,
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
        ]);

        // Clear verified session data
        session()->forget(['verified_account_name', 'verified_account_number', 'verified_bank_code', 'verified_bank_name']);

        $successMsg = 'Your withdrawal of ₦' . number_format($request->amount) . ' has been submitted successfully';

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $successMsg]);
        }

        return redirect()->back()->with('success', $successMsg);
    }

    public function depositPost(Request $request)
    {


        $request->validate([
            'amount' => 'required|numeric',
            'bank_name' => 'required',
            'account_name' => 'required',

        ]);
        if ($request->amount < 3000) {
            return redirect()->back()->with('error', 'Minimum deposit amount is 3000 NGN');
        }

        // $image_path = public_path() . '/imagepath/';
        //upload the image

        $walletfunds = Hisotry::where('user_id', '=', Auth::user()->id)->where('status', '=', 'pending')->where('type', '=', 'deposit')->get();
        if (count($walletfunds) == 0) {

            $wallet = new Deposit;
            $wallet = [
                'user_id' => Auth::user()->id,
                'amount' => $request->amount,
                'name' => $request->bank_name,
                'bank_account' => $request->account_name,
                'payment_method' => $request->email,
                'transaction_id' => 'N/A' . time(),
                'status' => 'pending',
            ];
            // dd( $wallet );
            Deposit::create($wallet);

            Hisotry::create([
                'user_id' => Auth::user()->id,
                'action' => 'Deposit',
                'amount' => $request->amount,
                'type' => 'deposit',
                'date' => now()->toDateString(),
                'status' => 'pending',
                'transaction_id' => 'N/A' . time() . 'VST',
                // 'account_number' => $request->account_number,
                'bank_name' => $request->bank_name,
                'account_name' => $request->account_name,
            ]);

            return redirect()->back()->with('massage', 'Your request has been sent successfully');
        } else {
            return redirect()->back()->with('error', 'You already have a pending request please wait for approval');
        }
    }

    public function activatePlan(Request $request, $id)
    {
        // dd( "Activating plan with ID: $id" );
        $order = Product::find($id);
        if ($order->price <= Auth::user()->recharge) {
            $input = [
                'user_id' => Auth::user()->id,
                'product_id' => $order->id,
                'name' => $order->name,
                'daily' => $order->daily,
                'duration' => $order->duration,
                'total' => $order->daily * $order->duration,
                'commission' => 30,
                'status' => 'on',
                'image' => $order->image ?? null,
                'expires' => Carbon::now()->addDays((int) $order->duration)->startOfDay(),
                'price' => $order->price,
            ];
            // dd($input);

            Active_product::create($input);

            // Update user's order balance
            $user = User::where('id', '=', Auth::user()->id)->first();
            $user->recharge = $user->recharge - $order->price;
            $user->save();

            // Check for referral
            $referee = $user->referred_by;
            if ($referee != null) {
                $uplink = User::where('referral_id', '=', $referee)->first();

                // 6% earned
                $earned = $order->price * 30 / 100;
                $uplink->referral = $uplink->referral + $earned;
                $uplink->save();

                // Record daily History
                Hisotry::create([
                    'user_id' => $uplink->id,
                    'action' => 'Referral Commission',
                    'amount' => $earned,
                    'type' => 'referral',
                    'date' => now()->toDateString(),
                    'status' => 'completed',
                    'transaction_id' => 'REFC' . time() . 'VST',
                ]);
            }

            return redirect()->back()->with('massage', 'Investment plan activated successfully!');
        } else {
            return redirect()->back()->with('error', 'Not Enough Balance Please Recharge 5000 NGN To Activate Boost Plan');
        }
    }

    /**
     * Get active products for the current user (API endpoint)
     */
    public function getActiveProducts(Request $request)
    {
        $user = Auth::user();

        $activeProducts = Active_product::where('user_id', $user->id)
            ->where('status', 'on')
            ->select('id', 'user_id', 'product_id', 'expires', 'status')
            ->get();

        return response()->json([
            'success' => true,
            'products' => $activeProducts
        ]);
    }

    /**
     * Get daily profit report for authenticated user
     */
    public function getInvestmentReport(Request $request)
    {
        $user = Auth::user();

        $balances = Balance::where('user_id', $user->id)
            ->where('type', 'daily_return')
            ->orderBy('created_at', 'desc')
            ->select('id', 'user_id', 'type', 'amount', 'created_at')
            ->get();

        return response()->json([
            'success' => true,
            'balances' => $balances
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Deposit;
use App\Models\Hisotry;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    //
    public function dashboard()
    {
        $pends = Hisotry::where('type', '=', 'withdraw')->where('status', '=', 'pending')->orderBy('created_at', 'desc')->get();
        // dd($pends);
        return view('admin.dashboard', compact('pends'));
    }
    public function loginadmin()
    {
        return view('auth.admin');
    }

    public function create_admin()
    {
        Admin::create([
            'email' => 'MyAdmin@gmail.com',
            'password' => Hash::make('MyAdmin'),
            'name' => 'MyAdmin',
        ]);

        return redirect('/');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (auth()->guard('admin')->attempt($credentials)) {
            // Authentication passed...
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    public function aprovewit(Request $request)
    {
        $pending = Hisotry::where('id', '=', $request->id)->first();
        // dd($pending);
        if ($pending) {
            $pending->status = 'approved';
            $pending->save();
            return redirect()->back()->with('massage', ' withdrawal was  approved...₦' . number_format($pending->amount, 2, '.', ','));
        } else {
            return redirect()->back()->with('error', 'Withdrawal request not found.');
        }
    }

    public function rejectwit(Request $request)
    {
        $pending = Hisotry::where('id', '=', $request->id)->first();
        // dd($pending);
        if ($pending) {
            $pending->status = 'rejected';
            $pending->save();
        }
        // refund user balance logic can be added here if needed
        $user = User::where('id', '=', $pending->user_id)->first();
        if ($pending->balance == 'referral') {
            $user->referral += $pending->amount;
        } else {
            $user->balance += $pending->amount;
        }
        $user->save();

        return redirect()->back()->with('massage', 'withdrawal was  rejected...₦' . number_format($pending->amount, 2, '.', ','));
    }

    public function aproveped(Request $request)
    {
        $pending = Hisotry::where('id', '=', $request->id)->first();
        $user = User::where('id', '=', $pending->user_id)->first();

        if ($pending) {
            $pending->status = 'approved';
            $pending->save();
            $user->recharge     += $pending->amount;
            $user->save();
            return redirect()->back()->with('massage', ' deposit was  approved...₦' . number_format($pending->amount, 2, '.', ','));
        } else {
            return redirect()->back()->with('error', 'Deposit request not found.');
        }
    }

    public function rejectped(Request $request)
    {
        $pending = Hisotry::where('id', '=', $request->id)->first();
        // dd($pending);
        if ($pending) {
            $pending->status = 'rejected';
            $pending->save();
        }
        return redirect()->back()->with('massage', 'deposit was  rejected...₦' . number_format($pending->amount, 2, '.', ','));
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users', compact('users'));
    }

    public function updateUser(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'balance' => 'required|numeric',
            'referral' => 'nullable|numeric',
            'recharge' => 'nullable|numeric',
            'withdrawn' => 'nullable|numeric',
            'status' => 'required|string|in:active,inactive,banned',
        ]);

        $user = User::find($data['user_id']);
        if (! $user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // Update only balances and status. Do NOT change username or email here.
        $user->balance = $data['balance'];
        $user->referral = $data['referral'] ?? $user->referral;
        $user->recharge = $data['recharge'] ?? $user->recharge;
        $user->withdrawn = $data['withdrawn'] ?? $user->withdrawn;
        $user->status = $data['status'];

        $user->save();

        return redirect()->back()->with('message', 'User updated successfully.');
    }

    public function approve_deposits()
    {
        $deposits = Hisotry::where('status', '=', 'pending')->where('type', '=', 'deposit')->orderBy('created_at', 'desc')->get();
        return view('admin.pending', compact('deposits'));
    }

    public function investments()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('admin.invest', compact('products'));
    }

    public function storeProduct(Request $request)
    {
        // dd( $request->all());
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'daily' => 'required',
            'duration' => 'required',
            'commission' => 'required',
            'status' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $r = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $r);
        $data = [
            'name' => $request->name,
            'price' => $request->price,
            'daily' => $request->daily,
            'duration' => $request->duration,
            'commission' => $request->commission,
            'status' => $request->status,
            'image' => $r,
        ];



        if ($data) {
            Product::create($data);
            return redirect()->back()->with('message', 'Investment plan created successfully.');
        }
        return redirect()->back()->with('error', 'Failed to create investment plan.');
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::find($id);
        // dd($product);
        if (!$product) {
            return redirect()->back()->with('error', 'Investment plan not found.');
        }

        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'daily' => 'required',
            'duration' => 'required',
            'commission' => 'required',
            'status' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);


        if ($request->image != null) {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
           $r = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $r);
        } else {
            $r = $product->image; // Keep existing image if no new image is uploaded
        }

          
        $data = [
            'name' => $request->name,
            'price' => $request->price,
            'daily' => $request->daily,
            'duration' => $request->duration,
            'commission' => $request->commission,
            'status' => $request->status,
            'image' => $r,
        ];

        

        if ($data) {
            $product->update($data);
            return redirect()->back()->with('message', 'Investment plan updated successfully.');
        }
        return redirect()->back()->with('error', 'Failed to update investment plan.');
    }

    public function deleteProduct($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return redirect()->back()->with('error', 'Investment plan not found.');
        }

        // Delete image if exists
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return redirect()->back()->with('message', 'Investment plan deleted successfully.');
    }
}

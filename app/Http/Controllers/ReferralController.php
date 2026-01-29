<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Active_product;
use App\Models\Commission;
use Illuminate\Support\Facades\Auth;

class ReferralController extends Controller
{
    /**
     * Get all referrals for the authenticated user
     * Returns users where referred_by = current user's referral_id
     * Including their investment packages and commissions from Commission table
     */
    public function getReferrals(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            // Get all users who were referred by this user (where their referred_by matches this user's referral_id)
            $referrals = User::where('referred_by', $user->referral_id)
                ->select('id', 'name', 'username', 'email', 'created_at', 'referral')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($ref) {
                    // Get all active investment packages for this referral
                    $investments = Active_product::where('user_id', $ref->id)
                        ->select('id', 'name', 'price', 'daily', 'duration', 'commission', 'status')
                        ->get();

                    // Get commission from Commission table for this user
                    $commissions = Commission::where('user_id', $ref->id)
                        ->select('type', 'amount', 'date')
                        ->get();

                    // Calculate totals
                    $totalInvestment = $investments->sum('price');
                    $totalCommissionEarned = $commissions->sum('amount');
                    $referralCommissions = $commissions->where('type', 'referral')->sum('amount');
                    $investmentCommissions = $commissions->where('type', 'invest')->sum('amount');

                    return [
                        'id' => $ref->id,
                        'name' => $ref->name,
                        'username' => $ref->username,
                        'email' => $ref->email,
                        'created_at' => $ref->created_at,
                        'total_invested' => $totalInvestment,
                        'investment_count' => count($investments),
                        'investments' => $investments,
                        'commission_earned' => $ref->referral ?? 0,
                        'total_commissions' => $totalCommissionEarned,
                        'referral_commissions' => $referralCommissions,
                        'investment_commissions' => $investmentCommissions,
                        'commissions' => $commissions,
                    ];
                });

            $totalCommission = $referrals->sum('commission_earned');
            $totalCommissionTable = $referrals->sum('total_commissions');
            $totalInvested = $referrals->sum('total_invested');

            return response()->json([
                'success' => true,
                'referrals' => $referrals,
                'total_referrals' => count($referrals),
                'total_commission_earned' => $totalCommission,
                'total_commission_from_table' => $totalCommissionTable,
                'total_invested_by_referrals' => $totalInvested
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching referrals: ' . $e->getMessage()
            ], 500);
        }
    }
}

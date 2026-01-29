<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hisotry;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    /**
     * Get recent activity/transactions from History table for the authenticated user
     */
    public function getRecentActivity(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            // Get transactions from History table
            $transactions = Hisotry::where('user_id', $user->id)
                ->select('action', 'amount', 'type', 'status', 'date', 'bank_name', 'account_name', 'transaction_id')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($trans) {
                    return [
                        'action' => $trans->action,
                        'type' => $trans->type,
                        'amount' => $trans->amount,
                        'status' => $trans->status,
                        'date' => $trans->date ?? $trans->created_at,
                        'bank_name' => $trans->bank_name,
                        'account_name' => $trans->account_name,
                        'transaction_id' => $trans->transaction_id,
                    ];
                });

            return response()->json([
                'success' => true,
                'transactions' => $transactions
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching transactions: ' . $e->getMessage()
            ], 500);
        }
    }
}

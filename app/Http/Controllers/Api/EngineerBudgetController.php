<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EngineerBudgetController extends Controller
{
    /**
     * Transfer budget to engineer (RSS, Manager, Admin only)
     */
    public function transferBudget(Request $request)
    {
        $user = $request->user();

        // Only RSS, Manager, and Admin can transfer budget
        if (!in_array($user->role, ['rss', 'hd_rss', 'manager_operasional_rss', 'admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk transfer budget',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'engineer_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $engineer = User::findOrFail($request->engineer_id);

        // Verify the user is an engineer
        if ($engineer->role !== 'engineer') {
            return response()->json([
                'success' => false,
                'message' => 'User harus memiliki role engineer',
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Add amount to engineer's budget balance
            $engineer->budget_balance = $engineer->budget_balance + $request->amount;
            $engineer->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Budget berhasil ditransfer ke engineer',
                'data' => [
                    'engineer_id' => $engineer->id,
                    'engineer_name' => $engineer->name,
                    'amount_transferred' => $request->amount,
                    'new_balance' => $engineer->budget_balance,
                    'notes' => $request->notes,
                ],
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Transfer gagal: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get budget balance for authenticated engineer
     */
    public function getBalance(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'engineer_id' => $user->id,
                'engineer_name' => $user->name,
                'budget_balance' => $user->budget_balance,
            ],
        ]);
    }

    /**
     * Get budget balance for specific engineer (RSS/Manager/Admin only)
     */
    public function getEngineerBalance(Request $request, $engineerId)
    {
        $user = $request->user();

        // Only RSS, Manager, and Admin can view other engineer's balance
        if (!in_array($user->role, ['rss', 'hd_rss', 'manager_operasional_rss', 'admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses',
            ], 403);
        }

        $engineer = User::findOrFail($engineerId);

        if ($engineer->role !== 'engineer') {
            return response()->json([
                'success' => false,
                'message' => 'User bukan engineer',
            ], 400);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'engineer_id' => $engineer->id,
                'engineer_name' => $engineer->name,
                'budget_balance' => $engineer->budget_balance,
            ],
        ]);
    }
}

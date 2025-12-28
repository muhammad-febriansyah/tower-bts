<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use App\Models\BudgetTransfer;
use App\Models\BudgetOperasional;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class RssBudgetController extends Controller
{
    /**
     * Display all budget requests for RSS/Manager review.
     */
    public function index(Request $request)
    {
        $query = BudgetRequest::with([
            'requester:id,name,email,no_hp',
            'reviewer:id,name,email',
            'troubleTicket:id,ticket_number,jenis_tt,deskripsi_masalah',
            'asetLumpsum:id,merk,jenis,serial_number,status'
        ]);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('requester_id')) {
            $query->where('requested_by', $request->requester_id);
        }

        if ($request->has('tanggal_from')) {
            $query->whereDate('created_at', '>=', $request->tanggal_from);
        }

        if ($request->has('tanggal_to')) {
            $query->whereDate('created_at', '<=', $request->tanggal_to);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('request_number', 'like', '%' . $search . '%')
                    ->orWhere('detil_spesifikasi', 'like', '%' . $search . '%');
            });
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);
        $budgetRequests = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $budgetRequests
        ]);
    }

    /**
     * Display the specified budget request.
     */
    public function show($id)
    {
        $budgetRequest = BudgetRequest::with([
            'requester:id,name,email,no_hp,area_kerja',
            'reviewer:id,name,email',
            'troubleTicket:id,ticket_number,jenis_tt,deskripsi_masalah,status',
            'asetLumpsum:id,merk,jenis,serial_number,status,site_id',
            'budgetTransfer'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $budgetRequest
        ]);
    }

    /**
     * Review and approve/reject a budget request.
     */
    public function review(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:approved,rejected',
            'catatan_rss' => 'required_if:status,rejected|nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $budgetRequest = BudgetRequest::findOrFail($id);

        if ($budgetRequest->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Budget request has already been reviewed',
                'current_status' => $budgetRequest->status
            ], 400);
        }

        $budgetRequest->status = $request->status;
        $budgetRequest->catatan_rss = $request->catatan_rss;
        $budgetRequest->reviewed_by = $user->id;
        $budgetRequest->reviewed_at = now();
        $budgetRequest->save();

        $budgetRequest->load(['requester:id,name,email', 'reviewer:id,name,email']);

        return response()->json([
            'success' => true,
            'message' => 'Budget request ' . $request->status . ' successfully',
            'data' => $budgetRequest
        ]);
    }

    /**
     * Transfer approved budget to engineer.
     */
    public function transfer(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'catatan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $budgetRequest = BudgetRequest::with('requester')->findOrFail($id);

        if ($budgetRequest->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Only approved budget requests can be transferred',
                'current_status' => $budgetRequest->status
            ], 400);
        }

        if ($budgetRequest->budgetTransfer()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Budget has already been transferred'
            ], 400);
        }

        $yearMonth = now()->format('Ym');
        $lastTransfer = BudgetTransfer::where('transfer_number', 'like', "BT-{$yearMonth}-%")
            ->orderBy('transfer_number', 'desc')
            ->first();

        if ($lastTransfer) {
            $lastNumber = intval(substr($lastTransfer->transfer_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        $transferNumber = "BT-{$yearMonth}-{$newNumber}";

        DB::beginTransaction();
        try {
            $transfer = BudgetTransfer::create([
                'transfer_number' => $transferNumber,
                'budget_request_id' => $budgetRequest->id,
                'from_rss_id' => $user->id,
                'to_engineer_id' => $budgetRequest->requested_by,
                'jumlah' => $budgetRequest->estimasi_biaya,
                'catatan' => $request->catatan,
                'tanggal_transfer' => now()
            ]);

            BudgetOperasional::create([
                'engineer_id' => $budgetRequest->requested_by,
                'kategori' => $budgetRequest->troubleTicket ? 'Corrective Maintenance' : 'Preventive Maintenance',
                'jumlah' => $budgetRequest->estimasi_biaya,
                'saldo_sisa' => $budgetRequest->estimasi_biaya,
                'tanggal_dropping' => now(),
                'keterangan' => "Transfer from Budget Request: {$budgetRequest->request_number}"
            ]);

            $budgetRequest->status = 'transferred';
            $budgetRequest->save();

            DB::commit();

            $transfer->load([
                'budgetRequest:id,request_number,estimasi_biaya',
                'fromRss:id,name,email',
                'toEngineer:id,name,email'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Budget transferred successfully',
                'data' => $transfer
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to transfer budget: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get dashboard statistics for RSS/Manager.
     */
    public function dashboard(Request $request)
    {
        $totalRequests = BudgetRequest::count();
        $pending = BudgetRequest::where('status', 'pending')->count();
        $approved = BudgetRequest::where('status', 'approved')->count();
        $rejected = BudgetRequest::where('status', 'rejected')->count();
        $transferred = BudgetRequest::where('status', 'transferred')->count();

        $totalPendingAmount = BudgetRequest::where('status', 'pending')->sum('estimasi_biaya');
        $totalApprovedAmount = BudgetRequest::where('status', 'approved')->sum('estimasi_biaya');
        $totalTransferredAmount = BudgetRequest::where('status', 'transferred')->sum('estimasi_biaya');

        $byEngineer = BudgetRequest::with('requester:id,name')
            ->selectRaw('requested_by, COUNT(*) as total_requests, SUM(estimasi_biaya) as total_amount')
            ->groupBy('requested_by')
            ->orderByDesc('total_requests')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'engineer_id' => $item->requested_by,
                    'engineer_name' => $item->requester->name ?? 'Unknown',
                    'total_requests' => $item->total_requests,
                    'total_amount' => $item->total_amount
                ];
            });

        $pendingRequests = BudgetRequest::with([
            'requester:id,name,email',
            'troubleTicket:id,ticket_number,jenis_tt'
        ])
        ->where('status', 'pending')
        ->orderBy('created_at', 'asc')
        ->limit(10)
        ->get();

        $approvedNotTransferred = BudgetRequest::with([
            'requester:id,name,email',
            'troubleTicket:id,ticket_number'
        ])
        ->where('status', 'approved')
        ->whereDoesntHave('budgetTransfer')
        ->orderBy('reviewed_at', 'asc')
        ->limit(10)
        ->get();

        $recentTransfers = BudgetTransfer::with([
            'budgetRequest:id,request_number',
            'fromRss:id,name',
            'toEngineer:id,name'
        ])
        ->orderBy('tanggal_transfer', 'desc')
        ->limit(10)
        ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => [
                    'total_requests' => $totalRequests,
                    'pending' => $pending,
                    'approved' => $approved,
                    'rejected' => $rejected,
                    'transferred' => $transferred,
                    'total_pending_amount' => $totalPendingAmount,
                    'total_approved_amount' => $totalApprovedAmount,
                    'total_transferred_amount' => $totalTransferredAmount
                ],
                'by_engineer' => $byEngineer,
                'pending_requests' => $pendingRequests,
                'approved_not_transferred' => $approvedNotTransferred,
                'recent_transfers' => $recentTransfers
            ]
        ]);
    }

    /**
     * Get all budget transfers.
     */
    public function transfers(Request $request)
    {
        $query = BudgetTransfer::with([
            'budgetRequest:id,request_number,estimasi_biaya',
            'fromRss:id,name,email',
            'toEngineer:id,name,email'
        ]);

        if ($request->has('engineer_id')) {
            $query->where('to_engineer_id', $request->engineer_id);
        }

        if ($request->has('tanggal_from')) {
            $query->whereDate('tanggal_transfer', '>=', $request->tanggal_from);
        }

        if ($request->has('tanggal_to')) {
            $query->whereDate('tanggal_transfer', '<=', $request->tanggal_to);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transfer_number', 'like', '%' . $search . '%');
            });
        }

        $sortBy = $request->get('sort_by', 'tanggal_transfer');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);
        $transfers = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $transfers
        ]);
    }
}

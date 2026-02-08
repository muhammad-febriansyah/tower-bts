<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use App\Models\LumpsumItem;
use App\Models\ShoppingListItem;
use App\Models\TroubleTicket;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BudgetRequestController extends Controller
{
    /**
     * Get all budget requests for authenticated user
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = BudgetRequest::with(['troubleTicket', 'requester', 'reviewer']);

        if ($user->role === 'engineer') {
            $query->where('requested_by', $user->id);

            \Log::info('Filtering budget requests for user', [
                'user_id' => $user->id,
                'user_role' => $user->role,
                'filter_applied' => 'requested_by = ' . $user->id
            ]);
        } else {
            \Log::info('No filter applied - viewing all budget requests', [
                'user_id' => $user->id,
                'user_role' => $user->role
            ]);
        }

        $query->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $budgetRequests = $query->paginate(20);

        return response()->json([
            'debug_info' => [
                'user_id' => $user->id,
                'user_role' => $user->role,
                'filter_applied' => $user->role === 'engineer' ? 'requested_by = ' . $user->id : 'none (viewing all)',
                'total_results' => $budgetRequests->total(),
            ],
            'budget_requests' => $budgetRequests->map(function ($budget) {
                return [
                    'id' => $budget->id,
                    'request_number' => $budget->request_number,
                    'trouble_ticket' => $budget->troubleTicket ? [
                        'id' => $budget->troubleTicket->id,
                        'ticket_number' => $budget->troubleTicket->ticket_number,
                        'title' => $budget->troubleTicket->judul_masalah,
                    ] : null,
                    'specification' => $budget->detil_spesifikasi,
                    'photos' => $budget->photos,
                    'estimated_cost' => $budget->estimasi_biaya,
                    'status' => $budget->status,
                    'notes' => $budget->catatan_rss,
                    'reviewed_at' => $budget->reviewed_at?->format('Y-m-d H:i:s'),
                    'created_at' => $budget->created_at->format('Y-m-d H:i:s'),
                ];
            }),
            'meta' => [
                'current_page' => $budgetRequests->currentPage(),
                'last_page' => $budgetRequests->lastPage(),
                'per_page' => $budgetRequests->perPage(),
                'total' => $budgetRequests->total(),
            ],
        ]);
    }

    /**
     * Get single budget request details
     */
    public function show($id)
    {
        $budget = BudgetRequest::with(['troubleTicket.site', 'requester', 'reviewer', 'budgetTransfer'])
            ->findOrFail($id);

        $user = request()->user();

        // Cast to integer untuk memastikan perbandingan yang benar
        $budgetOwnerId = (int) $budget->requested_by;
        $currentUserId = (int) $user->id;

        \Log::info('Budget Request Detail Access', [
            'budget_id' => $id,
            'budget_requested_by' => $budgetOwnerId,
            'user_id' => $currentUserId,
            'user_role' => $user->role,
            'is_owner' => $budgetOwnerId === $currentUserId,
        ]);

        if ($user->role === 'engineer' && $budgetOwnerId !== $currentUserId) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses untuk melihat permintaan anggaran ini.',
            ], 403);
        }

        return response()->json([
            'budget_request' => [
                'id' => $budget->id,
                'request_number' => $budget->request_number,
                'trouble_ticket' => $budget->troubleTicket ? [
                    'id' => $budget->troubleTicket->id,
                    'ticket_number' => $budget->troubleTicket->ticket_number,
                    'title' => $budget->troubleTicket->judul_masalah,
                    'site' => $budget->troubleTicket->site ? [
                        'id' => $budget->troubleTicket->site->id,
                        'site_id' => $budget->troubleTicket->site->site_id,
                        'name' => $budget->troubleTicket->site->site_name,
                        'area' => $budget->troubleTicket->site->area,
                    ] : null,
                ] : null,
                'specification' => $budget->detil_spesifikasi,
                'photos' => $budget->photos,
                'estimated_cost' => $budget->estimasi_biaya,
                'approved_amount' => $budget->approved_amount,
                'status' => $budget->status,
                'notes' => $budget->catatan_rss,
                'requester' => $budget->requester ? [
                    'id' => $budget->requester->id,
                    'name' => $budget->requester->name,
                ] : null,
                'reviewer' => $budget->reviewer ? [
                    'id' => $budget->reviewer->id,
                    'name' => $budget->reviewer->name,
                    'reviewed_at' => $budget->reviewed_at?->format('Y-m-d H:i:s'),
                ] : null,
                'budget_transfer' => $budget->budgetTransfer ? [
                    'id' => $budget->budgetTransfer->id,
                    'amount' => $budget->budgetTransfer->jumlah,
                    'transferred_at' => $budget->budgetTransfer->transferred_at?->format('Y-m-d H:i:s'),
                ] : null,
                'created_at' => $budget->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $budget->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Create new budget request
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'trouble_ticket_id' => 'required|exists:trouble_tickets,id',
            'detil_spesifikasi' => 'required|string',
            'estimasi_biaya' => 'required|numeric|min:0',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $user = $request->user();

        $ticket = TroubleTicket::findOrFail($validated['trouble_ticket_id']);
        if ($ticket->engineer_id !== $user->id) {
            return response()->json([
                'message' => 'Anda tidak ditugaskan untuk tiket ini',
            ], 403);
        }

        if ($ticket->budgetRequest) {
            return response()->json([
                'message' => 'Permintaan anggaran sudah ada untuk tiket ini',
            ], 422);
        }

        $year = date('Y');
        $month = date('m');
        $lastRequest = BudgetRequest::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastRequest ? (int)substr($lastRequest->request_number, -4) + 1 : 1;
        $requestNumber = sprintf('BR-%s%s-%04d', $year, $month, $sequence);

        // Handle photo uploads
        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $path = $photo->storeAs('budget_requests', $filename, 'public');
                $photoPaths[] = $path;
            }
        }

        $budgetRequest = BudgetRequest::create([
            'request_number' => $requestNumber,
            'referensi_type' => 'trouble_ticket',
            'referensi_id' => $validated['trouble_ticket_id'],
            'trouble_ticket_id' => $validated['trouble_ticket_id'],
            'detil_spesifikasi' => $validated['detil_spesifikasi'],
            'photos' => !empty($photoPaths) ? $photoPaths : null,
            'estimasi_biaya' => $validated['estimasi_biaya'],
            'status' => 'pending',
            'requested_by' => $user->id,
        ]);

        // Send WhatsApp notification to admins and managers
        $admins = User::whereIn('role', ['admin', 'rss', 'manager_operasional_rss'])
            ->where('is_active', true)
            ->get();

        if ($admins->count() > 0) {
            $waService = new WhatsAppService();
            $budgetRequest->load('troubleTicket');
            $waService->notifyBudgetRequest($budgetRequest, $user, $admins);
        }

        return response()->json([
            'message' => 'Permintaan anggaran berhasil dibuat',
            'budget_request' => [
                'id' => $budgetRequest->id,
                'request_number' => $budgetRequest->request_number,
                'specification' => $budgetRequest->detil_spesifikasi,
                'photos' => $budgetRequest->photos,
                'estimated_cost' => $budgetRequest->estimasi_biaya,
                'status' => $budgetRequest->status,
                'created_at' => $budgetRequest->created_at->format('Y-m-d H:i:s'),
            ],
        ], 201);
    }

    /**
     * Get dashboard statistics for budget requests
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $query = BudgetRequest::query();
        if ($user->role === 'engineer') {
            $query->where('requested_by', $user->id);
        }

        $stats = [
            'total_requests' => (clone $query)->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
            'transferred' => (clone $query)->where('status', 'transferred')->count(),
            'total_amount' => (clone $query)
                ->whereIn('status', ['approved', 'transferred'])
                ->sum('estimasi_biaya'),
        ];

        return response()->json([
            'stats' => $stats,
        ]);
    }

    /**
     * Approve budget request (RSS/Manager only)
     */
    public function approve(Request $request, $id)
    {
        $user = $request->user();

        if (!in_array($user->role, ['rss', 'manager', 'admin'])) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses untuk menyetujui permintaan anggaran',
            ], 403);
        }

        $validated = $request->validate([
            'approved_amount' => 'required|numeric|min:0',
            'confirmation_notes' => 'nullable|string',
        ]);

        $budget = BudgetRequest::with('requester')->findOrFail($id);

        if ($budget->status !== 'pending') {
            return response()->json([
                'message' => 'Permintaan anggaran sudah diproses sebelumnya',
            ], 422);
        }

        $approvedAmount = $validated['approved_amount'];

        // Update budget request
        $budget->update([
            'status' => 'approved',
            'approved_amount' => $approvedAmount,
            'confirmed_by' => $user->id,
            'confirmed_at' => now(),
            'confirmation_notes' => $validated['confirmation_notes'] ?? null,
        ]);

        // Kurangi saldo engineer sesuai approved_amount
        $engineer = $budget->requester;
        if ($engineer) {
            $engineer->decrement('budget_balance', $approvedAmount);

            \Log::info('Budget deducted from engineer (API)', [
                'engineer_id' => $engineer->id,
                'engineer_name' => $engineer->name,
                'budget_request_id' => $budget->id,
                'approved_amount' => $approvedAmount,
                'previous_balance' => $engineer->budget_balance + $approvedAmount,
                'new_balance' => $engineer->budget_balance,
            ]);
        }

        return response()->json([
            'message' => 'Permintaan anggaran berhasil disetujui. Saldo engineer telah dikurangi.',
            'budget_request' => [
                'id' => $budget->id,
                'request_number' => $budget->request_number,
                'estimated_cost' => $budget->estimasi_biaya,
                'approved_amount' => $budget->approved_amount,
                'status' => $budget->status,
                'confirmed_at' => $budget->confirmed_at->format('Y-m-d H:i:s'),
            ],
            'engineer' => [
                'id' => $engineer->id,
                'name' => $engineer->name,
                'budget_balance' => $engineer->budget_balance,
            ],
        ]);
    }

    /**
     * Reject budget request (RSS/Manager only)
     */
    public function reject(Request $request, $id)
    {
        $user = $request->user();

        if (!in_array($user->role, ['rss', 'manager', 'admin'])) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses untuk menolak permintaan anggaran',
            ], 403);
        }

        $validated = $request->validate([
            'confirmation_notes' => 'required|string',
        ]);

        $budget = BudgetRequest::findOrFail($id);

        if ($budget->status !== 'pending') {
            return response()->json([
                'message' => 'Permintaan anggaran sudah diproses sebelumnya',
            ], 422);
        }

        $budget->update([
            'status' => 'rejected',
            'confirmed_by' => $user->id,
            'confirmed_at' => now(),
            'confirmation_notes' => $validated['confirmation_notes'],
        ]);

        return response()->json([
            'message' => 'Permintaan anggaran ditolak',
            'budget_request' => [
                'id' => $budget->id,
                'request_number' => $budget->request_number,
                'status' => $budget->status,
                'confirmed_at' => $budget->confirmed_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Create budget request for lumpsum item
     */
    public function storeLumpsum(Request $request)
    {
        $validated = $request->validate([
            'lumpsum_item_id' => 'required|exists:lumpsum_items,id',
            'quantity' => 'nullable|integer|min:1',
            'detil_spesifikasi' => 'required|string',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $user = $request->user();

        if ($user->role !== 'engineer') {
            return response()->json([
                'message' => 'Hanya engineer yang dapat membuat permintaan anggaran lumpsum',
            ], 403);
        }

        $lumpsumItem = LumpsumItem::findOrFail($validated['lumpsum_item_id']);
        $quantity = $validated['quantity'] ?? 1;
        $estimatedCost = $lumpsumItem->nilai_per_bulan * $quantity;

        // Generate request number
        $year = date('Y');
        $month = date('m');
        $lastRequest = BudgetRequest::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastRequest ? (int)substr($lastRequest->request_number, -4) + 1 : 1;
        $requestNumber = sprintf('BR-LS-%s%s-%04d', $year, $month, $sequence);

        // Handle photo uploads
        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $path = $photo->storeAs('budget_requests', $filename, 'public');
                $photoPaths[] = $path;
            }
        }

        $budgetRequest = BudgetRequest::create([
            'request_number' => $requestNumber,
            'referensi_type' => 'lumpsum',
            'referensi_id' => $lumpsumItem->id,
            'lumpsum_item_id' => $lumpsumItem->id,
            'quantity' => $quantity,
            'detil_spesifikasi' => $validated['detil_spesifikasi'],
            'photos' => !empty($photoPaths) ? $photoPaths : null,
            'estimasi_biaya' => $estimatedCost,
            'status' => 'pending',
            'requested_by' => $user->id,
        ]);

        // Send WhatsApp notification
        $admins = User::whereIn('role', ['admin', 'rss', 'manager_operasional_rss'])
            ->where('is_active', true)
            ->get();

        if ($admins->count() > 0) {
            $waService = new WhatsAppService();
            $budgetRequest->load('lumpsumItem');
            $waService->notifyBudgetRequest($budgetRequest, $user, $admins);
        }

        return response()->json([
            'message' => 'Permintaan anggaran lumpsum berhasil dibuat',
            'budget_request' => [
                'id' => $budgetRequest->id,
                'request_number' => $budgetRequest->request_number,
                'lumpsum_item' => [
                    'id' => $lumpsumItem->id,
                    'description' => $lumpsumItem->description,
                    'regional' => $lumpsumItem->regional,
                ],
                'quantity' => $quantity,
                'specification' => $budgetRequest->detil_spesifikasi,
                'photos' => $budgetRequest->photos,
                'status' => $budgetRequest->status,
                'created_at' => $budgetRequest->created_at->format('Y-m-d H:i:s'),
            ],
        ], 201);
    }

    /**
     * Create budget request for shopping list item
     */
    public function storeShoppingList(Request $request)
    {
        $validated = $request->validate([
            'shopping_list_item_id' => 'required|exists:shopping_list_items,id',
            'quantity' => 'required|integer|min:1',
            'detil_spesifikasi' => 'nullable|string',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $user = $request->user();

        if ($user->role !== 'engineer') {
            return response()->json([
                'message' => 'Hanya engineer yang dapat membuat permintaan anggaran shopping list',
            ], 403);
        }

        $shoppingItem = ShoppingListItem::findOrFail($validated['shopping_list_item_id']);
        $quantity = $validated['quantity'];
        $estimatedCost = $shoppingItem->harga_total * $quantity;

        // Generate request number
        $year = date('Y');
        $month = date('m');
        $lastRequest = BudgetRequest::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastRequest ? (int)substr($lastRequest->request_number, -4) + 1 : 1;
        $requestNumber = sprintf('BR-SL-%s%s-%04d', $year, $month, $sequence);

        // Handle photo uploads
        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $path = $photo->storeAs('budget_requests', $filename, 'public');
                $photoPaths[] = $path;
            }
        }

        $budgetRequest = BudgetRequest::create([
            'request_number' => $requestNumber,
            'referensi_type' => 'shopping_list',
            'referensi_id' => $shoppingItem->id,
            'shopping_list_item_id' => $shoppingItem->id,
            'quantity' => $quantity,
            'detil_spesifikasi' => $validated['detil_spesifikasi'] ?? "Shopping List: {$shoppingItem->kode_cor} - {$shoppingItem->deskripsi_pekerjaan}",
            'photos' => !empty($photoPaths) ? $photoPaths : null,
            'estimasi_biaya' => $estimatedCost,
            'status' => 'pending',
            'requested_by' => $user->id,
        ]);

        // Send WhatsApp notification
        $admins = User::whereIn('role', ['admin', 'rss', 'manager_operasional_rss'])
            ->where('is_active', true)
            ->get();

        if ($admins->count() > 0) {
            $waService = new WhatsAppService();
            $budgetRequest->load('shoppingListItem');
            $waService->notifyBudgetRequest($budgetRequest, $user, $admins);
        }

        return response()->json([
            'message' => 'Permintaan anggaran shopping list berhasil dibuat',
            'budget_request' => [
                'id' => $budgetRequest->id,
                'request_number' => $budgetRequest->request_number,
                'shopping_list_item' => [
                    'id' => $shoppingItem->id,
                    'kode_cor' => $shoppingItem->kode_cor,
                    'description' => $shoppingItem->deskripsi_pekerjaan,
                    'satuan' => $shoppingItem->satuan,
                    'regional' => $shoppingItem->regional,
                ],
                'quantity' => $quantity,
                'specification' => $budgetRequest->detil_spesifikasi,
                'photos' => $budgetRequest->photos,
                'status' => $budgetRequest->status,
                'created_at' => $budgetRequest->created_at->format('Y-m-d H:i:s'),
            ],
        ], 201);
    }

    /**
     * Upload realization photos for approved budget request
     */
    public function uploadPhotos(Request $request, $id)
    {
        $validated = $request->validate([
            'photos' => 'required|array|min:1',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $user = $request->user();
        $budgetRequest = BudgetRequest::findOrFail($id);

        // Cast to integer untuk memastikan perbandingan yang benar
        $budgetOwnerId = (int) $budgetRequest->requested_by;
        $currentUserId = (int) $user->id;

        // Only engineer who created the request can upload photos
        if ($budgetOwnerId !== $currentUserId) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses untuk mengupload foto',
            ], 403);
        }

        // Only approved requests can have photos uploaded
        if ($budgetRequest->status !== 'approved') {
            return response()->json([
                'message' => 'Hanya permintaan yang sudah disetujui yang bisa diupload foto',
            ], 400);
        }

        // Get existing photos
        $existingPhotos = $budgetRequest->photos ?? [];

        // Handle photo uploads
        $newPhotoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $path = $photo->storeAs('budget_requests', $filename, 'public');
                $newPhotoPaths[] = $path;
            }
        }

        // Merge with existing photos
        $allPhotos = array_merge($existingPhotos, $newPhotoPaths);

        // Update budget request with new photos
        $budgetRequest->update([
            'photos' => $allPhotos,
        ]);

        return response()->json([
            'message' => 'Foto berhasil diupload',
            'budget_request' => [
                'id' => $budgetRequest->id,
                'request_number' => $budgetRequest->request_number,
                'photos' => $budgetRequest->photos,
                'photos_count' => count($budgetRequest->photos ?? []),
            ],
        ], 200);
    }
}

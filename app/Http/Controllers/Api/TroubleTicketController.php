<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TroubleTicket;
use App\Models\TicketType;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TroubleTicketController extends Controller
{
    /**
     * Get all trouble tickets for authenticated user
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = TroubleTicket::with(['site', 'engineer', 'creator']);

        if ($user->role === 'engineer') {
            $query->where('engineer_id', $user->id);

            \Log::info('Filtering tickets for user', [
                'user_id' => $user->id,
                'user_role' => $user->role,
                'filter_applied' => 'engineer_id = ' . $user->id
            ]);
        }
        elseif (in_array($user->role, ['rss', 'hd_rss']) && $user->area_kerja) {
            $query->whereHas('site', function($q) use ($user) {
                $q->where('area', $user->area_kerja);
            });

            \Log::info('Filtering tickets by area for RSS/HD_RSS', [
                'user_id' => $user->id,
                'user_role' => $user->role,
                'area_kerja' => $user->area_kerja,
                'filter_applied' => 'site.area = ' . $user->area_kerja
            ]);
        }
        else {
            \Log::info('No filter applied - viewing all tickets', [
                'user_id' => $user->id,
                'user_role' => $user->role
            ]);
        }

        $query->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tickets = $query->paginate(20);

        return response()->json([
            'debug_info' => [
                'user_id' => $user->id,
                'user_role' => $user->role,
                'filter_applied' => $user->role === 'engineer' ? 'engineer_id = ' . $user->id : 'none (viewing all)',
                'total_results' => $tickets->total(),
            ],
            'tickets' => $tickets->map(function ($ticket) {
                return [
                    'id' => $ticket->id,
                    'ticket_number' => $ticket->ticket_number,
                    'title' => $ticket->judul_masalah,
                    'description' => $ticket->deskripsi_masalah,
                    'priority' => $ticket->priority,
                    'status' => $ticket->status,
                    'site' => $ticket->site ? [
                        'id' => $ticket->site->id,
                        'site_id' => $ticket->site->site_id,
                        'name' => $ticket->site->site_name,
                        'area' => $ticket->site->area,
                        'region' => $ticket->site->region,
                        'address' => $ticket->site->alamat,
                        'latitude' => $ticket->site->latitude,
                        'longitude' => $ticket->site->longitude,
                    ] : null,
                    'engineer' => $ticket->engineer ? [
                        'id' => $ticket->engineer->id,
                        'name' => $ticket->engineer->name,
                        'email' => $ticket->engineer->email,
                    ] : null,
                    'assigned_at' => $ticket->assigned_at?->format('Y-m-d H:i:s'),
                    'started_at' => $ticket->started_at?->format('Y-m-d H:i:s'),
                    'completed_at' => $ticket->completed_at?->format('Y-m-d H:i:s'),
                    'work_start_time' => $ticket->work_start_time,
                    'work_end_time' => $ticket->work_end_time,
                    'created_at' => $ticket->created_at->format('Y-m-d H:i:s'),
                ];
            }),
            'meta' => [
                'current_page' => $tickets->currentPage(),
                'last_page' => $tickets->lastPage(),
                'per_page' => $tickets->perPage(),
                'total' => $tickets->total(),
            ],
        ]);
    }

    /**
     * Get single trouble ticket details
     */
    public function show($id)
    {
        $ticket = TroubleTicket::with(['site', 'engineer', 'creator', 'budgetRequests'])
            ->findOrFail($id);

        return response()->json([
            'ticket' => [
                'id' => $ticket->id,
                'ticket_number' => $ticket->ticket_number,
                'title' => $ticket->judul_masalah,
                'description' => $ticket->deskripsi_masalah,
                'priority' => $ticket->priority,
                'status' => $ticket->status,
                'site' => $ticket->site ? [
                    'id' => $ticket->site->id,
                    'site_id' => $ticket->site->site_id,
                    'name' => $ticket->site->site_name,
                    'area' => $ticket->site->area,
                    'region' => $ticket->site->region,
                    'address' => $ticket->site->alamat,
                    'latitude' => $ticket->site->latitude,
                    'longitude' => $ticket->site->longitude,
                ] : null,
                'engineer' => $ticket->engineer ? [
                    'id' => $ticket->engineer->id,
                    'name' => $ticket->engineer->name,
                    'phone' => $ticket->engineer->no_hp,
                ] : null,
                'budget_request' => $ticket->budgetRequests->first() ? [
                    'id' => $ticket->budgetRequests->first()->id,
                    'request_number' => $ticket->budgetRequests->first()->request_number,
                    'estimated_cost' => $ticket->budgetRequests->first()->estimasi_biaya,
                    'status' => $ticket->budgetRequests->first()->status,
                ] : null,
                'foto_before' => $ticket->foto_before ? Storage::url($ticket->foto_before) : null,
                'foto_after' => $ticket->foto_after ? Storage::url($ticket->foto_after) : null,
                'catatan_engineer' => $ticket->catatan_engineer,
                'assigned_at' => $ticket->assigned_at?->format('Y-m-d H:i:s'),
                'started_at' => $ticket->started_at?->format('Y-m-d H:i:s'),
                'completed_at' => $ticket->completed_at?->format('Y-m-d H:i:s'),
                'work_start_time' => $ticket->work_start_time,
                'work_end_time' => $ticket->work_end_time,
                'created_at' => $ticket->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $ticket->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Update ticket status
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:assigned,in_progress,pending,completed,cancelled',
            'catatan_engineer' => 'nullable|string',
            'started_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
            'work_start_time' => 'nullable|date_format:H:i',
            'work_end_time' => 'nullable|date_format:H:i',
        ]);

        $ticket = TroubleTicket::findOrFail($id);
        $user = $request->user();

        $canUpdate = false;

        if (in_array($user->role, ['admin', 'hd_rss', 'rss', 'manager_operasional_rss'])) {
            $canUpdate = true;
        } elseif ($user->role === 'engineer') {
            if ($ticket->engineer_id === $user->id) {
                $canUpdate = true;
            }
        }

        if (!$canUpdate) {
            return response()->json([
                'error' => true,
                'message' => 'Anda tidak memiliki akses untuk memperbarui tiket ini',
            ], 403);
        }

        $ticket->status = $validated['status'];

        // Allow manual input of started_at, or auto-set if not provided
        if (isset($validated['started_at'])) {
            $ticket->started_at = $validated['started_at'];
        } elseif ($validated['status'] === 'in_progress' && !$ticket->started_at) {
            $ticket->started_at = now();
        }

        // Allow manual input of completed_at, or auto-set if not provided
        if (isset($validated['completed_at'])) {
            $ticket->completed_at = $validated['completed_at'];
        } elseif ($validated['status'] === 'completed' && !$ticket->completed_at) {
            $ticket->completed_at = now();
        }

        if (isset($validated['catatan_engineer'])) {
            $ticket->catatan_engineer = $validated['catatan_engineer'];
        }

        if (isset($validated['work_start_time'])) {
            $ticket->work_start_time = $validated['work_start_time'];
        }

        if (isset($validated['work_end_time'])) {
            $ticket->work_end_time = $validated['work_end_time'];
        }

        $ticket->save();

        return response()->json([
            'message' => 'Status tiket berhasil diperbarui',
            'ticket' => [
                'id' => $ticket->id,
                'status' => $ticket->status,
                'catatan_engineer' => $ticket->catatan_engineer,
                'started_at' => $ticket->started_at?->format('Y-m-d H:i:s'),
                'completed_at' => $ticket->completed_at?->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Start work on ticket (captures current datetime)
     */
    public function startWork(Request $request, $id)
    {
        $ticket = TroubleTicket::findOrFail($id);
        $user = $request->user();

        // Only assigned engineer can start work
        if ($user->role !== 'engineer' || $ticket->engineer_id !== $user->id) {
            return response()->json([
                'error' => true,
                'message' => 'Anda tidak memiliki akses untuk memulai tiket ini',
            ], 403);
        }

        // Can't start if already started
        if ($ticket->started_at) {
            return response()->json([
                'error' => true,
                'message' => 'Pekerjaan sudah dimulai sebelumnya',
                'started_at' => $ticket->started_at->format('Y-m-d H:i:s'),
            ], 400);
        }

        $ticket->started_at = now();
        $ticket->status = 'in_progress';
        $ticket->save();

        return response()->json([
            'message' => 'Pekerjaan berhasil dimulai',
            'ticket' => [
                'id' => $ticket->id,
                'status' => $ticket->status,
                'started_at' => $ticket->started_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Upload photos for ticket
     */
    public function uploadPhotos(Request $request, $id)
    {
        $validated = $request->validate([
            'foto_before' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'foto_after' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $ticket = TroubleTicket::findOrFail($id);

        if ($ticket->engineer_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses untuk memperbarui tiket ini',
            ], 403);
        }

        if ($request->hasFile('foto_before')) {
            if ($ticket->foto_before && Storage::disk('public')->exists($ticket->foto_before)) {
                Storage::disk('public')->delete($ticket->foto_before);
            }
            $ticket->foto_before = $request->file('foto_before')->store('tickets/before', 'public');
        }

        if ($request->hasFile('foto_after')) {
            if ($ticket->foto_after && Storage::disk('public')->exists($ticket->foto_after)) {
                Storage::disk('public')->delete($ticket->foto_after);
            }
            $ticket->foto_after = $request->file('foto_after')->store('tickets/after', 'public');
        }

        $ticket->save();

        return response()->json([
            'message' => 'Foto berhasil diunggah',
            'ticket' => [
                'id' => $ticket->id,
                'foto_before' => $ticket->foto_before ? Storage::url($ticket->foto_before) : null,
                'foto_after' => $ticket->foto_after ? Storage::url($ticket->foto_after) : null,
            ],
        ]);
    }

    /**
     * Get dashboard statistics for engineer
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $query = TroubleTicket::query();

        if ($user->role === 'engineer') {
            $query->where('engineer_id', $user->id);
        }
        elseif (in_array($user->role, ['rss', 'hd_rss']) && $user->area_kerja) {
            $query->whereHas('site', function($q) use ($user) {
                $q->where('area', $user->area_kerja);
            });
        }

        $stats = [
            'total_assigned' => (clone $query)->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
        ];

        return response()->json([
            'stats' => $stats,
        ]);
    }

    /**
     * Create a new trouble ticket (HD RSS or Admin only).
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['hd_rss', 'admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Only HD RSS can create trouble tickets'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'site_id' => 'required|exists:sites,id',
            'jenis_tt' => 'required|exists:ticket_types,code',
            'judul_masalah' => 'required|string|max:255',
            'deskripsi_masalah' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical',
            'estimated_budget' => 'nullable|numeric|min:0',
            'engineer_id' => 'nullable|exists:users,id',
            'work_start_time' => 'nullable|date_format:H:i',
            'work_end_time' => 'nullable|date_format:H:i',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // If engineer is assigned during creation, check budget
        if ($request->filled('engineer_id') && $request->filled('estimated_budget') && $request->estimated_budget > 0) {
            $engineer = User::findOrFail($request->engineer_id);
            if ($engineer->role !== 'engineer') {
                return response()->json([
                    'success' => false,
                    'message' => 'Assigned user must be an engineer'
                ], 400);
            }

            if ($engineer->budget_balance < $request->estimated_budget) {
                return response()->json([
                    'success' => false,
                    'message' => 'Saldo engineer tidak mencukupi untuk tiket ini',
                    'required_budget' => $request->estimated_budget,
                    'current_balance' => $engineer->budget_balance,
                ], 400);
            }
        }

        $yearMonth = now()->format('Ym');
        $lastTicket = TroubleTicket::where('ticket_number', 'like', "TT-{$yearMonth}-%")
            ->orderBy('ticket_number', 'desc')
            ->first();

        if ($lastTicket) {
            $lastNumber = intval(substr($lastTicket->ticket_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        $ticketNumber = "TT-{$yearMonth}-{$newNumber}";

        $status = $request->filled('engineer_id') ? 'assigned' : 'pending';

        DB::beginTransaction();
        try {
            // Deduct budget if engineer is assigned during creation
            if ($request->filled('engineer_id') && $request->filled('estimated_budget') && $request->estimated_budget > 0) {
                $engineer = User::findOrFail($request->engineer_id);
                $engineer->budget_balance = $engineer->budget_balance - $request->estimated_budget;
                $engineer->save();
            }

            $ticket = TroubleTicket::create([
                'ticket_number' => $ticketNumber,
                'site_id' => $request->site_id,
                'jenis_tt' => $request->jenis_tt,
                'judul_masalah' => $request->judul_masalah,
                'deskripsi_masalah' => $request->deskripsi_masalah,
                'priority' => $request->priority,
                'prioritas' => $request->priority, // untuk backward compatibility
                'estimated_budget' => $request->estimated_budget ?? 0,
                'engineer_id' => $request->engineer_id,
                'assigned_at' => $request->filled('engineer_id') ? now() : null,
                'work_start_time' => $request->work_start_time,
                'work_end_time' => $request->work_end_time,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'status' => $status,
                'created_by' => $user->id
            ]);

            DB::commit();

            // Send WhatsApp notification if engineer is assigned
            if ($ticket->engineer_id) {
                $engineer = User::find($ticket->engineer_id);
                if ($engineer && $engineer->no_hp) {
                    $waService = new WhatsAppService();
                    $waService->notifyTicketAssignment($ticket, $engineer);
                }
            }

            $ticket->load(['site:id,site_id,site_name', 'creator:id,name,email']);

            return response()->json([
                'success' => true,
                'message' => 'Trouble ticket created successfully' . ($request->filled('engineer_id') && $request->estimated_budget > 0 ? ' dan budget berhasil dipotong' : ''),
                'data' => $ticket
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Ticket creation failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Assign trouble ticket to engineer (HD RSS, RSS, or Manager only).
     */
    public function assign(Request $request, $id)
    {
        $user = $request->user();

        if (!in_array($user->role, ['hd_rss', 'rss', 'manager_operasional_rss'])) {
            return response()->json([
                'success' => false,
                'message' => 'Only HD RSS, RSS, or Manager can assign tickets'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'engineer_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $ticket = TroubleTicket::findOrFail($id);

        $engineer = User::findOrFail($request->engineer_id);
        if ($engineer->role !== 'engineer') {
            return response()->json([
                'success' => false,
                'message' => 'Assigned user must be an engineer'
            ], 400);
        }

        // Check if engineer has sufficient budget balance
        if ($ticket->estimated_budget > 0 && $engineer->budget_balance < $ticket->estimated_budget) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo engineer tidak mencukupi untuk tiket ini',
                'required_budget' => $ticket->estimated_budget,
                'current_balance' => $engineer->budget_balance,
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Deduct budget from engineer's balance if estimated_budget > 0
            if ($ticket->estimated_budget > 0) {
                $engineer->budget_balance = $engineer->budget_balance - $ticket->estimated_budget;
                $engineer->save();
            }

            $ticket->engineer_id = $request->engineer_id;
            $ticket->status = 'assigned';
            $ticket->assigned_at = now();
            $ticket->save();

            DB::commit();

            // Send WhatsApp notification to assigned engineer
            if ($engineer->no_hp) {
                $waService = new WhatsAppService();
                $waService->notifyTicketAssignment($ticket, $engineer);
            }

            $ticket->load(['site:id,site_id,site_name', 'engineer:id,name,email']);

            return response()->json([
                'success' => true,
                'message' => 'Ticket assigned successfully' . ($ticket->estimated_budget > 0 ? ' dan budget berhasil dipotong' : ''),
                'data' => $ticket,
                'engineer_new_balance' => $engineer->budget_balance,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Assignment failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}

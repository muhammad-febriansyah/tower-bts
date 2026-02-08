<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceOrder;
use App\Models\MaintenanceSowItem;
use App\Models\MaintenanceEvidence;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class MaintenanceOrderController extends Controller
{
    /**
     * Get all maintenance orders for authenticated user
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = MaintenanceOrder::with(['site', 'engineer', 'sowItems', 'evidences']);

        // Filter by role
        if ($user->role === 'engineer') {
            $query->where('engineer_id', $user->id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by geofencing status
        if ($request->filled('geofencing_status')) {
            $query->where('geofencing_status', $request->geofencing_status);
        }

        $orders = $query->latest()->paginate(20);

        return response()->json([
            'error' => false,
            'message' => 'Maintenance orders retrieved successfully',
            'data' => [
                'orders' => $orders->map(function ($order) {
                    return $this->formatMaintenanceOrder($order);
                })->values()->toArray(),
                'meta' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'per_page' => $orders->perPage(),
                    'total' => $orders->total(),
                ],
            ],
        ]);
    }

    /**
     * Get dashboard statistics
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $query = MaintenanceOrder::query();

        if ($user->role === 'engineer') {
            $query->where('engineer_id', $user->id);
        }

        $stats = [
            'total' => $query->count(),
            'open' => (clone $query)->where('status', 'open')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'done' => (clone $query)->where('status', 'done')->count(),
            'geofencing_inactive' => (clone $query)->where('geofencing_status', 'inactive')->count(),
        ];

        return response()->json([
            'error' => false,
            'message' => 'Dashboard statistics retrieved successfully',
            'data' => [
                'stats' => $stats,
            ],
        ]);
    }

    /**
     * Get single maintenance order details
     */
    public function show($id)
    {
        $order = MaintenanceOrder::with(['site', 'engineer', 'creator', 'sowItems.evidences'])
            ->findOrFail($id);

        return response()->json([
            'error' => false,
            'message' => 'Maintenance order retrieved successfully',
            'data' => [
                'order' => $this->formatMaintenanceOrderDetail($order),
            ],
        ]);
    }

    /**
     * Create new maintenance order (HD RSS only)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'site_id' => 'required|string|exists:sites,site_id',
            'tenant_name' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'engineer_id' => 'nullable|exists:users,id',
            'geofencing_status' => 'nullable|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => true,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();
        try {
            $site = Site::where('site_id', $request->site_id)->firstOrFail();

            // Generate order number
            $orderNumber = 'MO_' . strtoupper(Str::random(3)) . '_' . now()->format('dmY') . '_' . strtoupper(substr($site->site_name, 0, 3));

            $order = MaintenanceOrder::create([
                'order_number' => $orderNumber,
                'site_id' => $request->site_id,
                'site_name' => $site->site_name,
                'tenant_name' => $request->tenant_name,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'engineer_id' => $request->engineer_id,
                'geofencing_status' => $request->geofencing_status ?? 'active',
                'created_by' => $request->user()->id,
                'assigned_at' => $request->engineer_id ? now() : null,
            ]);

            // Create default SOW items for MO Site
            $this->createDefaultSowItems($order, 'mo_site');

            // Create default SOW items for MO Tenant if tenant_name is provided
            if ($request->tenant_name) {
                $this->createDefaultSowItems($order, 'mo_tenant');
            }

            DB::commit();

            return response()->json([
                'error' => false,
                'message' => 'Maintenance order created successfully',
                'data' => [
                    'order' => $this->formatMaintenanceOrderDetail($order->load(['sowItems', 'evidences'])),
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => true,
                'message' => 'Failed to create maintenance order: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Start maintenance work
     */
    public function startWork(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'work_start_time' => 'required|date_format:H:i',
            'distance_from_site' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => true,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $order = MaintenanceOrder::findOrFail($id);

        // Check if engineer is assigned to this order
        if ($order->engineer_id !== $request->user()->id) {
            return response()->json([
                'error' => true,
                'message' => 'You are not assigned to this maintenance order',
            ], 403);
        }

        if ($order->status !== 'open') {
            return response()->json([
                'error' => true,
                'message' => 'Maintenance order is not in open status',
            ], 400);
        }

        $order->update([
            'status' => 'in_progress',
            'started_at' => now(),
            'work_start_time' => $request->work_start_time,
            'distance_from_site' => $request->distance_from_site,
        ]);

        return response()->json([
            'error' => false,
            'message' => 'Maintenance work started successfully',
            'data' => [
                'order' => $this->formatMaintenanceOrder($order),
            ],
        ]);
    }

    /**
     * Upload evidence for SOW item
     */
    public function uploadEvidence(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'sow_item_id' => 'required|exists:maintenance_sow_items,id',
            'evidence_type' => 'required|string',
            'file' => 'required|file|mimes:jpeg,jpg,png,pdf|max:10240',
            'description' => 'nullable|string',
            'is_draft' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => true,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $order = MaintenanceOrder::findOrFail($id);

        // Check if engineer is assigned to this order
        if ($order->engineer_id !== $request->user()->id) {
            return response()->json([
                'error' => true,
                'message' => 'You are not assigned to this maintenance order',
            ], 403);
        }

        DB::beginTransaction();
        try {
            // Store file
            $file = $request->file('file');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('maintenance/evidences', $fileName, 'public');

            // Create evidence
            $evidence = MaintenanceEvidence::create([
                'maintenance_order_id' => $order->id,
                'sow_item_id' => $request->sow_item_id,
                'evidence_type' => $request->evidence_type,
                'file_path' => $filePath,
                'file_type' => in_array($file->getClientOriginalExtension(), ['jpg', 'jpeg', 'png']) ? 'image' : 'document',
                'is_draft' => $request->is_draft ?? false,
                'synced_at' => $request->is_draft ? null : now(),
                'description' => $request->description,
            ]);

            DB::commit();

            return response()->json([
                'error' => false,
                'message' => 'Evidence uploaded successfully',
                'data' => [
                    'evidence' => [
                        'id' => $evidence->id,
                        'evidence_type' => $evidence->evidence_type,
                        'file_url' => Storage::url($evidence->file_path),
                        'file_type' => $evidence->file_type,
                        'is_draft' => $evidence->is_draft,
                        'synced_at' => $evidence->synced_at?->format('Y-m-d H:i:s'),
                        'description' => $evidence->description,
                    ],
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => true,
                'message' => 'Failed to upload evidence: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync draft evidence (mark as synced)
     */
    public function syncEvidence(Request $request, $id, $evidenceId)
    {
        $evidence = MaintenanceEvidence::where('maintenance_order_id', $id)
            ->where('id', $evidenceId)
            ->firstOrFail();

        if (!$evidence->is_draft) {
            return response()->json([
                'error' => true,
                'message' => 'Evidence is not in draft mode',
            ], 400);
        }

        $evidence->markAsSynced();

        return response()->json([
            'error' => false,
            'message' => 'Evidence synced successfully',
            'data' => [
                'evidence' => [
                    'id' => $evidence->id,
                    'is_draft' => $evidence->is_draft,
                    'synced_at' => $evidence->synced_at?->format('Y-m-d H:i:s'),
                ],
            ],
        ]);
    }

    /**
     * Update SOW item status
     */
    public function updateSowItem(Request $request, $id, $sowItemId)
    {
        $validator = Validator::make($request->all(), [
            'is_completed' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => true,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $order = MaintenanceOrder::findOrFail($id);
        $sowItem = MaintenanceSowItem::where('maintenance_order_id', $id)
            ->where('id', $sowItemId)
            ->firstOrFail();

        // Check if engineer is assigned to this order
        if ($order->engineer_id !== $request->user()->id) {
            return response()->json([
                'error' => true,
                'message' => 'You are not assigned to this maintenance order',
            ], 403);
        }

        $sowItem->update([
            'is_completed' => $request->is_completed,
            'completed_at' => $request->is_completed ? now() : null,
        ]);

        return response()->json([
            'error' => false,
            'message' => 'SOW item updated successfully',
            'data' => [
                'sow_item' => [
                    'id' => $sowItem->id,
                    'is_completed' => $sowItem->is_completed,
                    'completed_at' => $sowItem->completed_at?->format('Y-m-d H:i:s'),
                ],
            ],
        ]);
    }

    /**
     * Complete maintenance order
     */
    public function complete(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'work_end_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => true,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $order = MaintenanceOrder::with('sowItems')->findOrFail($id);

        // Check if engineer is assigned to this order
        if ($order->engineer_id !== $request->user()->id) {
            return response()->json([
                'error' => true,
                'message' => 'You are not assigned to this maintenance order',
            ], 403);
        }

        if ($order->status !== 'in_progress') {
            return response()->json([
                'error' => true,
                'message' => 'Maintenance order is not in progress',
            ], 400);
        }

        // Check if all SOW items are completed
        $allCompleted = $order->sowItems->every(function ($item) {
            return $item->is_completed;
        });

        if (!$allCompleted) {
            return response()->json([
                'error' => true,
                'message' => 'All SOW items must be completed before finishing maintenance order',
            ], 400);
        }

        $order->update([
            'status' => 'done',
            'completed_at' => now(),
            'work_end_time' => $request->work_end_time,
            'notes' => $request->notes,
        ]);

        return response()->json([
            'error' => false,
            'message' => 'Maintenance order completed successfully',
            'data' => [
                'order' => $this->formatMaintenanceOrder($order),
            ],
        ]);
    }

    /**
     * Create default SOW items for maintenance order
     */
    private function createDefaultSowItems(MaintenanceOrder $order, string $category)
    {
        if ($category === 'mo_site') {
            $items = [
                ['code' => 'proteksi', 'name' => 'Pemeriharaan sistem proteksi dan kelengkapannya', 'icon' => 'shield', 'order' => 1],
                ['code' => 'penerangan', 'name' => 'Pemeriharaan sistem penerangan dan aksesoris pendukungnya', 'icon' => 'bulb', 'order' => 2],
                ['code' => 'access_road', 'name' => 'Pemeriharaan access road (jalan akses ke lokasi site)', 'icon' => 'road', 'order' => 3],
                ['code' => 'tower', 'name' => 'Pemeriharaan tower SST, Pole, Monopole, Tubular', 'icon' => 'tower', 'order' => 4],
                ['code' => 'pagar', 'name' => 'Pemeriharaan pagar & halaman', 'icon' => 'fence', 'order' => 5],
            ];
        } else {
            $items = [
                ['code' => 'antena_mw', 'name' => 'Validasi data antena MW', 'icon' => 'antenna', 'order' => 1],
                ['code' => 'antena_rf', 'name' => 'Validasi data antena RF', 'icon' => 'antenna', 'order' => 2],
                ['code' => 'antena_rru', 'name' => 'Validasi data antena RRU', 'icon' => 'antenna', 'order' => 3],
                ['code' => 'site_profile', 'name' => 'Pendataan aset dan pembuatan site profile', 'icon' => 'document', 'order' => 4],
                ['code' => 'panel_kwh', 'name' => 'Pemeriharaan panel kwh meter dan kelengkapannya', 'icon' => 'meter', 'order' => 5],
                ['code' => 'instalasi', 'name' => 'Pemeriharaan sistem instalasi kelistrikan dan aksesoris pendukungnya', 'icon' => 'electric', 'order' => 6],
                ['code' => 'panel_acpdb', 'name' => 'Pemeriharaan panel ACPDB, DCPDB, MDP, SDP', 'icon' => 'panel', 'order' => 7],
            ];
        }

        foreach ($items as $item) {
            MaintenanceSowItem::create([
                'maintenance_order_id' => $order->id,
                'category' => $category,
                'item_code' => $item['code'],
                'item_name' => $item['name'],
                'item_icon' => $item['icon'],
                'order_index' => $item['order'],
            ]);
        }
    }

    /**
     * Format maintenance order for list
     */
    private function formatMaintenanceOrder($order)
    {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'site_id' => $order->site_id,
            'site_name' => $order->site_name,
            'tenant_name' => $order->tenant_name,
            'status' => $order->status,
            'geofencing_status' => $order->geofencing_status,
            'start_date' => $order->start_date->format('Y-m-d'),
            'end_date' => $order->end_date->format('Y-m-d'),
            'engineer' => $order->engineer ? [
                'id' => $order->engineer->id,
                'name' => $order->engineer->name,
                'email' => $order->engineer->email,
            ] : null,
            'sow_items_total' => $order->sowItems->count(),
            'sow_items_completed' => $order->sowItems->where('is_completed', true)->count(),
            'evidences_count' => $order->evidences->count(),
            'created_at' => $order->created_at->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Format maintenance order for detail
     */
    private function formatMaintenanceOrderDetail($order)
    {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'site' => $order->site ? [
                'id' => $order->site->id,
                'site_id' => $order->site->site_id,
                'site_name' => $order->site->site_name,
                'area' => $order->site->area,
                'region' => $order->site->region,
                'address' => $order->site->alamat,
                'latitude' => $order->site->latitude,
                'longitude' => $order->site->longitude,
            ] : null,
            'tenant_name' => $order->tenant_name,
            'status' => $order->status,
            'geofencing_status' => $order->geofencing_status,
            'start_date' => $order->start_date->format('Y-m-d'),
            'end_date' => $order->end_date->format('Y-m-d'),
            'engineer' => $order->engineer ? [
                'id' => $order->engineer->id,
                'name' => $order->engineer->name,
                'email' => $order->engineer->email,
                'phone' => $order->engineer->no_hp,
            ] : null,
            'work_start_time' => $order->work_start_time,
            'work_end_time' => $order->work_end_time,
            'distance_from_site' => $order->distance_from_site,
            'notes' => $order->notes,
            'sow_items' => $order->sowItems->map(function ($item) {
                return [
                    'id' => $item->id,
                    'category' => $item->category,
                    'item_code' => $item->item_code,
                    'item_name' => $item->item_name,
                    'item_icon' => $item->item_icon,
                    'is_completed' => $item->is_completed,
                    'completed_at' => $item->completed_at?->format('Y-m-d H:i:s'),
                    'evidences' => $item->evidences->map(function ($evidence) {
                        return [
                            'id' => $evidence->id,
                            'evidence_type' => $evidence->evidence_type,
                            'file_url' => Storage::url($evidence->file_path),
                            'file_type' => $evidence->file_type,
                            'is_draft' => $evidence->is_draft,
                            'synced_at' => $evidence->synced_at?->format('Y-m-d H:i:s'),
                            'description' => $evidence->description,
                        ];
                    })->values()->toArray(),
                ];
            })->values()->toArray(),
            'assigned_at' => $order->assigned_at?->format('Y-m-d H:i:s'),
            'started_at' => $order->started_at?->format('Y-m-d H:i:s'),
            'completed_at' => $order->completed_at?->format('Y-m-d H:i:s'),
            'created_at' => $order->created_at->format('Y-m-d H:i:s'),
        ];
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MbpRequest;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MbpController extends Controller
{
    /**
     * Get all MBP requests (filtered by role)
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = MbpRequest::with(['site', 'engineer', 'hdRss']);

        if ($user->role === 'engineer') {
            $query->where('engineer_id', $user->id);
        }
        elseif (in_array($user->role, ['rss', 'hd_rss']) && $user->area_kerja) {
            $query->whereHas('site', function($q) use ($user) {
                $q->where('area', $user->area_kerja);
            });
        }

        $query->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mbpRequests = $query->paginate(20);

        return response()->json([
            'mbp_requests' => $mbpRequests->map(function ($mbp) {
                return [
                    'id' => $mbp->id,
                    'mbp_number' => $mbp->mbp_number,
                    'site' => $mbp->site ? [
                        'id' => $mbp->site->id,
                        'site_id' => $mbp->site->site_id,
                        'name' => $mbp->site->site_name,
                        'area' => $mbp->site->area,
                    ] : null,
                    'keterangan_gangguan' => $mbp->keterangan_gangguan,
                    'status' => $mbp->status,
                    'engineer' => $mbp->engineer ? [
                        'id' => $mbp->engineer->id,
                        'name' => $mbp->engineer->name,
                    ] : null,
                    'submitted_at' => $mbp->submitted_at?->format('Y-m-d H:i:s'),
                    'assigned_at' => $mbp->assigned_at?->format('Y-m-d H:i:s'),
                    'setup_at' => $mbp->setup_at?->format('Y-m-d H:i:s'),
                    'completed_at' => $mbp->completed_at?->format('Y-m-d H:i:s'),
                    'created_at' => $mbp->created_at->format('Y-m-d H:i:s'),
                ];
            }),
            'meta' => [
                'current_page' => $mbpRequests->currentPage(),
                'last_page' => $mbpRequests->lastPage(),
                'per_page' => $mbpRequests->perPage(),
                'total' => $mbpRequests->total(),
            ],
        ]);
    }

    /**
     * Get single MBP request details
     */
    public function show($id)
    {
        $mbp = MbpRequest::with(['site', 'engineer', 'hdRss'])
            ->findOrFail($id);

        $user = request()->user();

        if ($user->role === 'engineer' && $mbp->engineer_id !== $user->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses untuk melihat permintaan MBP ini',
            ], 403);
        }

        return response()->json([
            'mbp_request' => [
                'id' => $mbp->id,
                'mbp_number' => $mbp->mbp_number,
                'site' => $mbp->site ? [
                    'id' => $mbp->site->id,
                    'site_id' => $mbp->site->site_id,
                    'name' => $mbp->site->site_name,
                    'area' => $mbp->site->area,
                    'address' => $mbp->site->alamat,
                    'latitude' => $mbp->site->latitude,
                    'longitude' => $mbp->site->longitude,
                ] : null,
                'keterangan_gangguan' => $mbp->keterangan_gangguan,
                'status' => $mbp->status,
                'hd_rss' => $mbp->hdRss ? [
                    'id' => $mbp->hdRss->id,
                    'name' => $mbp->hdRss->name,
                ] : null,
                'engineer' => $mbp->engineer ? [
                    'id' => $mbp->engineer->id,
                    'name' => $mbp->engineer->name,
                    'phone' => $mbp->engineer->no_hp,
                ] : null,
                'latitude_setup' => $mbp->latitude_setup,
                'longitude_setup' => $mbp->longitude_setup,
                'foto_instalasi' => $mbp->foto_instalasi ? array_map(function($path) {
                    return url(Storage::url($path));
                }, $mbp->foto_instalasi) : [],
                'catatan_engineer' => $mbp->catatan_engineer,
                'submitted_at' => $mbp->submitted_at?->format('Y-m-d H:i:s'),
                'assigned_at' => $mbp->assigned_at?->format('Y-m-d H:i:s'),
                'setup_at' => $mbp->setup_at?->format('Y-m-d H:i:s'),
                'completed_at' => $mbp->completed_at?->format('Y-m-d H:i:s'),
                'created_at' => $mbp->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $mbp->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Create new MBP request (HD RSS only)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'site_id' => 'required|exists:sites,id',
            'keterangan_gangguan' => 'nullable|string',
        ]);

        $user = $request->user();

        $yearMonth = now()->format('Ym');
        $lastMbp = MbpRequest::where('mbp_number', 'like', "MBP-{$yearMonth}-%")
            ->orderBy('mbp_number', 'desc')
            ->first();

        if ($lastMbp) {
            $lastNumber = intval(substr($lastMbp->mbp_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        $mbpNumber = "MBP-{$yearMonth}-{$newNumber}";

        $mbp = MbpRequest::create([
            'mbp_number' => $mbpNumber,
            'site_id' => $validated['site_id'],
            'keterangan_gangguan' => $validated['keterangan_gangguan'],
            'status' => 'requested',
            'hd_rss_id' => $user->id,
            'submitted_at' => now(),
        ]);

        $mbp->load(['site:id,site_id,site_name']);

        return response()->json([
            'message' => 'Permintaan MBP berhasil dibuat',
            'mbp_request' => [
                'id' => $mbp->id,
                'mbp_number' => $mbp->mbp_number,
                'status' => $mbp->status,
                'created_at' => $mbp->created_at->format('Y-m-d H:i:s'),
            ],
        ], 201);
    }

    /**
     * Assign MBP request to engineer (HD RSS only)
     */
    public function assign(Request $request, $id)
    {
        $validated = $request->validate([
            'engineer_id' => 'required|exists:users,id',
        ]);

        $mbp = MbpRequest::findOrFail($id);

        $engineer = User::findOrFail($validated['engineer_id']);
        if ($engineer->role !== 'engineer') {
            return response()->json([
                'message' => 'User yang ditugaskan harus engineer',
            ], 400);
        }

        $mbp->update([
            'engineer_id' => $validated['engineer_id'],
            'status' => 'assigned',
            'assigned_at' => now(),
        ]);

        $mbp->load(['site:id,site_id,site_name', 'engineer:id,name,email']);

        return response()->json([
            'message' => 'MBP berhasil ditugaskan',
            'mbp_request' => [
                'id' => $mbp->id,
                'mbp_number' => $mbp->mbp_number,
                'status' => $mbp->status,
                'engineer' => [
                    'id' => $mbp->engineer->id,
                    'name' => $mbp->engineer->name,
                ],
                'assigned_at' => $mbp->assigned_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Update MBP status (Engineer/Mitra only)
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:on_progress,completed,cancelled',
            'latitude_setup' => 'nullable|numeric|between:-90,90',
            'longitude_setup' => 'nullable|numeric|between:-180,180',
            'catatan_engineer' => 'nullable|string',
            'setup_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
        ]);

        $mbp = MbpRequest::findOrFail($id);
        $user = $request->user();

        if ($mbp->engineer_id !== $user->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses untuk memperbarui MBP ini',
            ], 403);
        }

        $mbp->status = $validated['status'];

        // Allow manual input of setup_at, or auto-set if not provided
        if (isset($validated['setup_at'])) {
            $mbp->setup_at = $validated['setup_at'];
        } elseif ($validated['status'] === 'on_progress' && !$mbp->setup_at) {
            $mbp->setup_at = now();
        }

        if ($validated['status'] === 'on_progress') {
            if (isset($validated['latitude_setup'])) {
                $mbp->latitude_setup = $validated['latitude_setup'];
            }
            if (isset($validated['longitude_setup'])) {
                $mbp->longitude_setup = $validated['longitude_setup'];
            }
        }

        // Allow manual input of completed_at, or auto-set if not provided
        if (isset($validated['completed_at'])) {
            $mbp->completed_at = $validated['completed_at'];
        } elseif ($validated['status'] === 'completed' && !$mbp->completed_at) {
            $mbp->completed_at = now();
        }

        if (isset($validated['catatan_engineer'])) {
            $mbp->catatan_engineer = $validated['catatan_engineer'];
        }

        $mbp->save();

        return response()->json([
            'message' => 'Status MBP berhasil diperbarui',
            'mbp_request' => [
                'id' => $mbp->id,
                'status' => $mbp->status,
                'setup_at' => $mbp->setup_at?->format('Y-m-d H:i:s'),
                'completed_at' => $mbp->completed_at?->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Start work on MBP (captures current datetime)
     */
    public function startWork(Request $request, $id)
    {
        $mbp = MbpRequest::findOrFail($id);
        $user = $request->user();

        // Only assigned engineer can start work
        if ($mbp->engineer_id !== $user->id) {
            return response()->json([
                'error' => true,
                'message' => 'Anda tidak memiliki akses untuk memulai MBP ini',
            ], 403);
        }

        // Can't start if already started
        if ($mbp->setup_at) {
            return response()->json([
                'error' => true,
                'message' => 'Pekerjaan sudah dimulai sebelumnya',
                'setup_at' => $mbp->setup_at->format('Y-m-d H:i:s'),
            ], 400);
        }

        $mbp->setup_at = now();
        $mbp->status = 'on_progress';

        // Capture GPS if provided
        if ($request->filled('latitude_setup')) {
            $mbp->latitude_setup = $request->latitude_setup;
        }
        if ($request->filled('longitude_setup')) {
            $mbp->longitude_setup = $request->longitude_setup;
        }

        $mbp->save();

        return response()->json([
            'message' => 'Pekerjaan MBP berhasil dimulai',
            'mbp_request' => [
                'id' => $mbp->id,
                'status' => $mbp->status,
                'setup_at' => $mbp->setup_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Upload documentation photos (Engineer/Mitra only)
     */
    public function uploadDocumentation(Request $request, $id)
    {
        $validated = $request->validate([
            'photos' => 'required|array|min:1|max:5',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:8192',
        ]);

        $mbp = MbpRequest::findOrFail($id);
        $user = $request->user();

        if ($mbp->engineer_id !== $user->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses untuk memperbarui MBP ini',
            ], 403);
        }

        $photos = [];

        foreach ($request->file('photos') as $photo) {
            $path = $photo->store('mbp/documentation', 'public');
            $photos[] = $path;
        }

        $existingPhotos = $mbp->foto_instalasi ?? [];
        $allPhotos = array_merge($existingPhotos, $photos);

        $mbp->update([
            'foto_instalasi' => $allPhotos,
        ]);

        return response()->json([
            'message' => 'Dokumentasi berhasil diunggah',
            'mbp_request' => [
                'id' => $mbp->id,
                'foto_instalasi' => array_map(function($path) {
                    return url(Storage::url($path));
                }, $allPhotos),
            ],
        ]);
    }

    /**
     * Get dashboard statistics for MBP
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $query = MbpRequest::query();

        if ($user->role === 'engineer') {
            $query->where('engineer_id', $user->id);
        }
        elseif (in_array($user->role, ['rss', 'hd_rss']) && $user->area_kerja) {
            $query->whereHas('site', function($q) use ($user) {
                $q->where('area', $user->area_kerja);
            });
        }

        $stats = [
            'total_requests' => (clone $query)->count(),
            'requested' => (clone $query)->where('status', 'requested')->count(),
            'assigned' => (clone $query)->where('status', 'assigned')->count(),
            'on_progress' => (clone $query)->where('status', 'on_progress')->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
            'cancelled' => (clone $query)->where('status', 'cancelled')->count(),
        ];

        return response()->json([
            'stats' => $stats,
        ]);
    }
}

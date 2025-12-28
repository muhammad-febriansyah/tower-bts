<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AsetLumpsum;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AsetLumpsumController extends Controller
{
    /**
     * Display a listing of lumpsum assets.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = AsetLumpsum::with([
            'site:id,site_id,site_name,area,region',
            'creator:id,name,email'
        ]);

        if ($user->role === 'engineer') {
            $query->where('created_by', $user->id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('site_id')) {
            $query->where('site_id', $request->site_id);
        }

        if ($request->has('jenis')) {
            $query->where('jenis', 'like', '%' . $request->jenis . '%');
        }

        if ($request->has('merk')) {
            $query->where('merk', 'like', '%' . $request->merk . '%');
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('serial_number', 'like', '%' . $search . '%')
                    ->orWhere('merk', 'like', '%' . $search . '%')
                    ->orWhere('jenis', 'like', '%' . $search . '%');
            });
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);
        $assets = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $assets
        ]);
    }

    /**
     * Store a newly created asset.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'site_id' => 'required|exists:sites,id',
            'merk' => 'required|string|max:100',
            'jenis' => 'required|string|max:100',
            'serial_number' => 'required|string|max:100|unique:aset_lumpsum,serial_number',
            'status' => 'required|in:baik,rusak',
            'foto_awal' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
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

        $site = Site::findOrFail($request->site_id);

        $fotoPath = null;
        if ($request->hasFile('foto_awal')) {
            $file = $request->file('foto_awal');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $fotoPath = $file->storeAs('aset_lumpsum', $filename, 'public');
        }

        $asset = AsetLumpsum::create([
            'site_id' => $request->site_id,
            'merk' => $request->merk,
            'jenis' => $request->jenis,
            'serial_number' => $request->serial_number,
            'status' => $request->status,
            'foto_awal' => $fotoPath,
            'catatan' => $request->catatan,
            'created_by' => $user->id
        ]);

        $asset->load(['site:id,site_id,site_name', 'creator:id,name,email']);

        return response()->json([
            'success' => true,
            'message' => 'Asset created successfully',
            'data' => $asset
        ], 201);
    }

    /**
     * Display the specified asset.
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $asset = AsetLumpsum::with([
            'site:id,site_id,site_name,area,region,address',
            'creator:id,name,email,no_hp',
            'budgetRequests' => function ($query) {
                $query->orderBy('created_at', 'desc');
            }
        ])->findOrFail($id);

        if ($user->role === 'engineer' && $asset->created_by !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view this asset'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $asset
        ]);
    }

    /**
     * Update the specified asset.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'site_id' => 'sometimes|required|exists:sites,id',
            'merk' => 'sometimes|required|string|max:100',
            'jenis' => 'sometimes|required|string|max:100',
            'serial_number' => 'sometimes|required|string|max:100|unique:aset_lumpsum,serial_number,' . $id,
            'status' => 'sometimes|required|in:baik,rusak',
            'foto_awal' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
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
        $asset = AsetLumpsum::findOrFail($id);

        if ($user->role === 'engineer' && $asset->created_by !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this asset'
            ], 403);
        }

        if ($request->hasFile('foto_awal')) {
            if ($asset->foto_awal) {
                Storage::disk('public')->delete($asset->foto_awal);
            }

            $file = $request->file('foto_awal');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $fotoPath = $file->storeAs('aset_lumpsum', $filename, 'public');
            $asset->foto_awal = $fotoPath;
        }

        if ($request->has('site_id')) {
            Site::findOrFail($request->site_id); // Verify exists
            $asset->site_id = $request->site_id;
        }
        if ($request->has('merk')) {
            $asset->merk = $request->merk;
        }
        if ($request->has('jenis')) {
            $asset->jenis = $request->jenis;
        }
        if ($request->has('serial_number')) {
            $asset->serial_number = $request->serial_number;
        }
        if ($request->has('status')) {
            $asset->status = $request->status;
        }
        if ($request->has('catatan')) {
            $asset->catatan = $request->catatan;
        }

        $asset->save();

        $asset->load(['site:id,site_id,site_name', 'creator:id,name,email']);

        return response()->json([
            'success' => true,
            'message' => 'Asset updated successfully',
            'data' => $asset
        ]);
    }

    /**
     * Remove the specified asset.
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $asset = AsetLumpsum::findOrFail($id);

        if ($user->role === 'engineer' && $asset->created_by !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this asset'
            ], 403);
        }

        if ($asset->budgetRequests()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete asset with existing budget requests'
            ], 400);
        }

        if ($asset->foto_awal) {
            Storage::disk('public')->delete($asset->foto_awal);
        }

        $asset->delete();

        return response()->json([
            'success' => true,
            'message' => 'Asset deleted successfully'
        ]);
    }

    /**
     * Get dashboard statistics for assets.
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $query = AsetLumpsum::query();

        if ($user->role === 'engineer') {
            $query->where('created_by', $user->id);
        }

        $totalAssets = $query->count();
        $assetsBaik = (clone $query)->where('status', 'baik')->count();
        $assetsRusak = (clone $query)->where('status', 'rusak')->count();

        $assetsBySite = (clone $query)
            ->with('site:id,site_id,site_name,area')
            ->get()
            ->groupBy('site_id')
            ->map(function ($items, $siteId) {
                $site = $items->first()->site;
                return [
                    'site_id' => $site->site_id ?? null,
                    'site_name' => $site->site_name ?? null,
                    'area' => $site->area ?? null,
                    'total' => $items->count(),
                    'baik' => $items->where('status', 'baik')->count(),
                    'rusak' => $items->where('status', 'rusak')->count()
                ];
            })->values();

        $assetsByType = (clone $query)
            ->selectRaw('jenis, COUNT(*) as total, SUM(CASE WHEN status = "baik" THEN 1 ELSE 0 END) as baik, SUM(CASE WHEN status = "rusak" THEN 1 ELSE 0 END) as rusak')
            ->groupBy('jenis')
            ->get();

        $recentDamaged = (clone $query)
            ->where('status', 'rusak')
            ->with(['site:id,site_id,site_name', 'creator:id,name'])
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        $needingAttention = (clone $query)
            ->where('status', 'rusak')
            ->whereDoesntHave('budgetRequests')
            ->with(['site:id,site_id,site_name'])
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => [
                    'total_assets' => $totalAssets,
                    'assets_baik' => $assetsBaik,
                    'assets_rusak' => $assetsRusak,
                    'persentase_baik' => $totalAssets > 0 ? round(($assetsBaik / $totalAssets) * 100, 2) : 0,
                    'persentase_rusak' => $totalAssets > 0 ? round(($assetsRusak / $totalAssets) * 100, 2) : 0
                ],
                'by_site' => $assetsBySite,
                'by_type' => $assetsByType,
                'recent_damaged' => $recentDamaged,
                'needing_attention' => $needingAttention
            ]
        ]);
    }
}

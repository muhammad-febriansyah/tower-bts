<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admin only.');
        }

        $query = Site::with('picEngineer');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('area')) {
            $query->where('area', $request->area);
        }

        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('site_id', 'like', '%' . $request->search . '%')
                  ->orWhere('site_name', 'like', '%' . $request->search . '%')
                  ->orWhere('alamat', 'like', '%' . $request->search . '%');
            });
        }

        $sites = $query->latest()->paginate(15);

        $areas = Site::select('area')->distinct()->pluck('area');
        $regions = Site::select('region')->distinct()->pluck('region');

        return view('admin.sites.index', compact('sites', 'areas', 'regions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admin only.');
        }

        $engineers = User::whereIn('role', ['engineer', 'mitra'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.sites.create', compact('engineers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admin only.');
        }

        $validated = $request->validate([
            'site_id' => 'required|string|max:100|unique:sites,site_id',
            'site_name' => 'required|string|max:255',
            'area' => 'required|string|max:100',
            'region' => 'required|string|max:100',
            'alamat' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|in:active,inactive,maintenance',
            'pic_engineer_id' => 'nullable|exists:users,id',
        ]);

        DB::beginTransaction();
        try {
            $site = Site::create($validated);

            ActivityLog::logActivity(
                'create_site',
                'site_management',
                $site,
                "Created new site: {$site->site_name} ({$site->site_id})"
            );

            DB::commit();

            return redirect()->route('admin.sites.index')
                ->with('success', 'Site created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to create site: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Site $site)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admin only.');
        }

        $site->load(['picEngineer', 'troubleTickets', 'mbpRequests']);

        return view('admin.sites.show', compact('site'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Site $site)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admin only.');
        }

        $engineers = User::whereIn('role', ['engineer', 'mitra'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.sites.edit', compact('site', 'engineers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Site $site)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admin only.');
        }

        $validated = $request->validate([
            'site_id' => 'required|string|max:100|unique:sites,site_id,' . $site->id,
            'site_name' => 'required|string|max:255',
            'area' => 'required|string|max:100',
            'region' => 'required|string|max:100',
            'alamat' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|in:active,inactive,maintenance',
            'pic_engineer_id' => 'nullable|exists:users,id',
        ]);

        DB::beginTransaction();
        try {
            $site->update($validated);

            ActivityLog::logActivity(
                'update_site',
                'site_management',
                $site,
                "Updated site: {$site->site_name} ({$site->site_id})"
            );

            DB::commit();

            return redirect()->route('admin.sites.index')
                ->with('success', 'Site updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to update site: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Site $site)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admin only.');
        }

        DB::beginTransaction();
        try {
            $siteName = $site->site_name;
            $siteId = $site->site_id;

            $site->delete();

            ActivityLog::logActivity(
                'delete_site',
                'site_management',
                null,
                "Deleted site: {$siteName} ({$siteId})"
            );

            DB::commit();

            return redirect()->route('admin.sites.index')
                ->with('success', 'Site deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete site: ' . $e->getMessage());
        }
    }
}

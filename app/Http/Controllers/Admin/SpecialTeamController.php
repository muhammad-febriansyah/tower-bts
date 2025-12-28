<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpecialTeam;
use Illuminate\Http\Request;

class SpecialTeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = SpecialTeam::query()
            ->when(request('search'), function ($query, $search) {
                $query->where('team_name', 'like', "%{$search}%")
                      ->orWhere('area_kerja', 'like', "%{$search}%");
            })
            ->when(request('team_type'), function ($query, $type) {
                $query->where('team_type', $type);
            })
            ->when(request('status'), function ($query, $status) {
                $query->where('is_active', $status === 'active');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.special-teams.index', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.special-teams.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'team_name' => 'required|string|max:255',
            'team_type' => 'required|in:civil,elektrik,mekanikal',
            'area_kerja' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        SpecialTeam::create($validated);

        return redirect()
            ->route('admin.special-teams.index')
            ->with('success', 'Tim khusus berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SpecialTeam $specialTeam)
    {
        $specialTeam->load(['assignments.troubleTicket']);

        return view('admin.special-teams.show', compact('specialTeam'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SpecialTeam $specialTeam)
    {
        return view('admin.special-teams.edit', compact('specialTeam'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SpecialTeam $specialTeam)
    {
        $validated = $request->validate([
            'team_name' => 'required|string|max:255',
            'team_type' => 'required|in:civil,elektrik,mekanikal',
            'area_kerja' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $specialTeam->update($validated);

        return redirect()
            ->route('admin.special-teams.index')
            ->with('success', 'Tim khusus berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SpecialTeam $specialTeam)
    {
        $specialTeam->delete();

        return redirect()
            ->route('admin.special-teams.index')
            ->with('success', 'Tim khusus berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Site;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    /**
     * Get all sites for authenticated user's area
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Site::with('picEngineer');


        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('site_name', 'like', '%' . $request->search . '%')
                  ->orWhere('site_id', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('area')) {
            $query->where('area', $request->area);
        }

        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sites = $query->latest()->paginate(20);

        return response()->json([
            'sites' => $sites->map(function ($site) {
                return [
                    'id' => $site->id,
                    'site_id' => $site->site_id,
                    'site_name' => $site->site_name,
                    'area' => $site->area,
                    'region' => $site->region,
                    'address' => $site->alamat,
                    'latitude' => $site->latitude,
                    'longitude' => $site->longitude,
                    'status' => $site->status,
                    'pic_engineer' => $site->picEngineer ? [
                        'id' => $site->picEngineer->id,
                        'name' => $site->picEngineer->name,
                        'phone' => $site->picEngineer->no_hp,
                    ] : null,
                ];
            }),
            'meta' => [
                'current_page' => $sites->currentPage(),
                'last_page' => $sites->lastPage(),
                'per_page' => $sites->perPage(),
                'total' => $sites->total(),
            ],
        ]);
    }

    /**
     * Get single site details
     */
    public function show($id)
    {
        $site = Site::with(['picEngineer', 'troubleTickets' => function($query) {
            $query->latest()->limit(5);
        }])->findOrFail($id);

        return response()->json([
            'site' => [
                'id' => $site->id,
                'site_id' => $site->site_id,
                'site_name' => $site->site_name,
                'area' => $site->area,
                'region' => $site->region,
                'address' => $site->alamat,
                'latitude' => $site->latitude,
                'longitude' => $site->longitude,
                'status' => $site->status,
                'pic_engineer' => $site->picEngineer ? [
                    'id' => $site->picEngineer->id,
                    'name' => $site->picEngineer->name,
                    'email' => $site->picEngineer->email,
                    'phone' => $site->picEngineer->no_hp,
                    'whatsapp' => $site->picEngineer->whatsapp,
                ] : null,
                'recent_tickets' => $site->troubleTickets->map(function ($ticket) {
                    return [
                        'id' => $ticket->id,
                        'ticket_number' => $ticket->ticket_number,
                        'title' => $ticket->judul_masalah,
                        'status' => $ticket->status,
                        'priority' => $ticket->priority,
                        'created_at' => $ticket->created_at->format('Y-m-d H:i:s'),
                    ];
                }),
                'created_at' => $site->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $site->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Get all areas (for filter)
     */
    public function areas()
    {
        $areas = Site::select('area')
            ->distinct()
            ->whereNotNull('area')
            ->orderBy('area')
            ->pluck('area');

        return response()->json([
            'areas' => $areas,
        ]);
    }

    /**
     * Get all regions (for filter)
     */
    public function regions()
    {
        $regions = Site::select('region')
            ->distinct()
            ->whereNotNull('region')
            ->orderBy('region')
            ->pluck('region');

        return response()->json([
            'regions' => $regions,
        ]);
    }
}

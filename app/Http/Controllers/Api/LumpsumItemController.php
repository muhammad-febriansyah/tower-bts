<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LumpsumItem;
use Illuminate\Http\Request;

class LumpsumItemController extends Controller
{
    /**
     * Get all active lumpsum items
     */
    public function index(Request $request)
    {
        $query = LumpsumItem::where('is_active', true);

        // Filter by regional if provided
        if ($request->has('regional')) {
            $query->where('regional', $request->regional);
        }

        $items = $query->orderBy('description')->get();

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    /**
     * Get single lumpsum item by ID
     */
    public function show($id)
    {
        $item = LumpsumItem::where('is_active', true)->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }
}

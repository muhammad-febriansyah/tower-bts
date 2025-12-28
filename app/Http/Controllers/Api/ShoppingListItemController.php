<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShoppingListItem;
use Illuminate\Http\Request;

class ShoppingListItemController extends Controller
{
    /**
     * Get all active shopping list items
     */
    public function index(Request $request)
    {
        $query = ShoppingListItem::where('is_active', true);

        // Filter by regional if provided
        if ($request->has('regional')) {
            $query->where('regional', $request->regional);
        }

        // Search by kode_cor or deskripsi if provided
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_cor', 'like', "%{$search}%")
                  ->orWhere('deskripsi_pekerjaan', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy('kode_cor')->get();

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    /**
     * Get single shopping list item by ID
     */
    public function show($id)
    {
        $item = ShoppingListItem::where('is_active', true)->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }

    /**
     * Get available regionals
     */
    public function getRegionals()
    {
        $regionals = ShoppingListItem::where('is_active', true)
            ->distinct()
            ->pluck('regional');

        return response()->json([
            'success' => true,
            'data' => $regionals,
        ]);
    }
}

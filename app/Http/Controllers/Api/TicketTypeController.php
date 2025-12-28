<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TicketType;
use Illuminate\Http\Request;

class TicketTypeController extends Controller
{
    /**
     * Get all active ticket types
     */
    public function index()
    {
        $ticketTypes = TicketType::active()->ordered()->get();

        return response()->json([
            'success' => true,
            'data' => $ticketTypes->map(function ($type) {
                return [
                    'id' => $type->id,
                    'name' => $type->name,
                    'code' => $type->code,
                    'description' => $type->description,
                    'order' => $type->order,
                ];
            }),
        ]);
    }
}

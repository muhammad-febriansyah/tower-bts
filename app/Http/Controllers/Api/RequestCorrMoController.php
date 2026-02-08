<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RequestCorrMo;
use App\Models\TroubleTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RequestCorrMoController extends Controller
{
    /**
     * Get all request corr MO
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = RequestCorrMo::with(['troubleTicket', 'creator']);

        // Filter by role
        if ($user->role === 'engineer') {
            $query->where('created_by', $user->id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $requests = $query->latest()->paginate(20);

        return response()->json([
            'error' => false,
            'message' => 'Request Corr MO retrieved successfully',
            'data' => [
                'requests' => $requests->map(function ($req) {
                    return $this->formatRequestCorrMo($req);
                })->values()->toArray(),
                'meta' => [
                    'current_page' => $requests->currentPage(),
                    'last_page' => $requests->lastPage(),
                    'per_page' => $requests->perPage(),
                    'total' => $requests->total(),
                ],
            ],
        ]);
    }

    /**
     * Get single request corr MO details
     */
    public function show($id)
    {
        $requestCorrMo = RequestCorrMo::with(['troubleTicket.site', 'creator'])
            ->findOrFail($id);

        return response()->json([
            'error' => false,
            'message' => 'Request Corr MO retrieved successfully',
            'data' => [
                'request' => $this->formatRequestCorrMoDetail($requestCorrMo),
            ],
        ]);
    }

    /**
     * Create new request corr MO from trouble ticket
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'trouble_ticket_id' => 'required|exists:trouble_tickets,id',
            'category' => 'required|in:CSR,Corrective,Penerangan Problem',
            'ticket_type' => 'required|string',
            'description' => 'nullable|string',
            'photo' => 'nullable|file|mimes:jpeg,jpg,png|max:10240',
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
            $troubleTicket = TroubleTicket::findOrFail($request->trouble_ticket_id);

            // Generate request number
            $requestNumber = 'CORRMO_' . $troubleTicket->ticket_number . '_' . strtoupper(Str::random(4));

            // Store photo if provided
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $photoPath = $file->storeAs('request_corr_mo/photos', $fileName, 'public');
            }

            $requestCorrMo = RequestCorrMo::create([
                'request_number' => $requestNumber,
                'trouble_ticket_id' => $request->trouble_ticket_id,
                'category' => $request->category,
                'ticket_type' => $request->ticket_type,
                'description' => $request->description,
                'photo_path' => $photoPath,
                'created_by' => $request->user()->id,
            ]);

            DB::commit();

            return response()->json([
                'error' => false,
                'message' => 'Request Corr MO created successfully',
                'data' => [
                    'request' => $this->formatRequestCorrMoDetail($requestCorrMo->load(['troubleTicket', 'creator'])),
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => true,
                'message' => 'Failed to create request corr MO: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload additional photo to existing request
     */
    public function uploadPhoto(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'photo' => 'required|file|mimes:jpeg,jpg,png|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => true,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $requestCorrMo = RequestCorrMo::findOrFail($id);

        // Check if user is the creator
        if ($requestCorrMo->created_by !== $request->user()->id) {
            return response()->json([
                'error' => true,
                'message' => 'You are not authorized to upload photo for this request',
            ], 403);
        }

        DB::beginTransaction();
        try {
            // Delete old photo if exists
            if ($requestCorrMo->photo_path) {
                Storage::disk('public')->delete($requestCorrMo->photo_path);
            }

            // Store new photo
            $file = $request->file('photo');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $photoPath = $file->storeAs('request_corr_mo/photos', $fileName, 'public');

            $requestCorrMo->update([
                'photo_path' => $photoPath,
            ]);

            DB::commit();

            return response()->json([
                'error' => false,
                'message' => 'Photo uploaded successfully',
                'data' => [
                    'photo_url' => Storage::url($photoPath),
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => true,
                'message' => 'Failed to upload photo: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Approve request corr MO (RSS/Manager only)
     */
    public function approve($id)
    {
        $requestCorrMo = RequestCorrMo::findOrFail($id);

        if ($requestCorrMo->status !== 'pending') {
            return response()->json([
                'error' => true,
                'message' => 'Request is not in pending status',
            ], 400);
        }

        $requestCorrMo->approve();

        return response()->json([
            'error' => false,
            'message' => 'Request Corr MO approved successfully',
            'data' => [
                'request' => $this->formatRequestCorrMo($requestCorrMo),
            ],
        ]);
    }

    /**
     * Reject request corr MO (RSS/Manager only)
     */
    public function reject($id)
    {
        $requestCorrMo = RequestCorrMo::findOrFail($id);

        if ($requestCorrMo->status !== 'pending') {
            return response()->json([
                'error' => true,
                'message' => 'Request is not in pending status',
            ], 400);
        }

        $requestCorrMo->reject();

        return response()->json([
            'error' => false,
            'message' => 'Request Corr MO rejected successfully',
            'data' => [
                'request' => $this->formatRequestCorrMo($requestCorrMo),
            ],
        ]);
    }

    /**
     * Get requests by trouble ticket
     */
    public function byTroubleTicket($troubleTicketId)
    {
        $requests = RequestCorrMo::with(['creator'])
            ->where('trouble_ticket_id', $troubleTicketId)
            ->latest()
            ->get();

        return response()->json([
            'error' => false,
            'message' => 'Requests retrieved successfully',
            'data' => [
                'requests' => $requests->map(function ($req) {
                    return $this->formatRequestCorrMo($req);
                })->values()->toArray(),
            ],
        ]);
    }

    /**
     * Format request corr MO for list
     */
    private function formatRequestCorrMo($request)
    {
        return [
            'id' => $request->id,
            'request_number' => $request->request_number,
            'category' => $request->category,
            'ticket_type' => $request->ticket_type,
            'status' => $request->status,
            'trouble_ticket' => $request->troubleTicket ? [
                'id' => $request->troubleTicket->id,
                'ticket_number' => $request->troubleTicket->ticket_number,
                'title' => $request->troubleTicket->judul_masalah,
            ] : null,
            'creator' => $request->creator ? [
                'id' => $request->creator->id,
                'name' => $request->creator->name,
            ] : null,
            'created_at' => $request->created_at->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Format request corr MO for detail
     */
    private function formatRequestCorrMoDetail($request)
    {
        return [
            'id' => $request->id,
            'request_number' => $request->request_number,
            'category' => $request->category,
            'ticket_type' => $request->ticket_type,
            'description' => $request->description,
            'photo_url' => $request->photo_path ? Storage::url($request->photo_path) : null,
            'status' => $request->status,
            'trouble_ticket' => $request->troubleTicket ? [
                'id' => $request->troubleTicket->id,
                'ticket_number' => $request->troubleTicket->ticket_number,
                'title' => $request->troubleTicket->judul_masalah,
                'description' => $request->troubleTicket->deskripsi_masalah,
                'site' => $request->troubleTicket->site ? [
                    'id' => $request->troubleTicket->site->id,
                    'site_id' => $request->troubleTicket->site->site_id,
                    'site_name' => $request->troubleTicket->site->site_name,
                ] : null,
            ] : null,
            'creator' => $request->creator ? [
                'id' => $request->creator->id,
                'name' => $request->creator->name,
                'email' => $request->creator->email,
                'phone' => $request->creator->no_hp,
            ] : null,
            'approved_at' => $request->approved_at?->format('Y-m-d H:i:s'),
            'rejected_at' => $request->rejected_at?->format('Y-m-d H:i:s'),
            'created_at' => $request->created_at->format('Y-m-d H:i:s'),
        ];
    }
}

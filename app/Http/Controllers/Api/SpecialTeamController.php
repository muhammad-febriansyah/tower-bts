<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SpecialTeam;
use App\Models\TroubleTicket;
use App\Models\TtSpecialTeamAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SpecialTeamController extends Controller
{
    /**
     * Display a listing of special teams.
     */
    public function index(Request $request)
    {
        $query = SpecialTeam::query();

        if ($request->has('team_type')) {
            $query->where('team_type', $request->team_type);
        }

        if ($request->has('area')) {
            $query->where('area', $request->area);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        if (!$request->has('is_active')) {
            $query->where('is_active', true);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('team_name', 'like', '%' . $search . '%')
                    ->orWhere('team_type', 'like', '%' . $search . '%');
            });
        }

        $sortBy = $request->get('sort_by', 'team_name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);
        $teams = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $teams
        ]);
    }

    /**
     * Display the specified special team.
     */
    public function show($id)
    {
        $team = SpecialTeam::with(['assignments' => function ($query) {
            $query->orderBy('created_at', 'desc')->limit(10);
        }])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $team
        ]);
    }

    /**
     * Assign special team to trouble ticket (Manager Operasional RSS only).
     */
    public function assignToTicket(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'manager_operasional_rss') {
            return response()->json([
                'success' => false,
                'message' => 'Only Manager Operasional RSS can assign special teams'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'trouble_ticket_id' => 'required|exists:trouble_tickets,id',
            'special_team_id' => 'required|exists:special_teams,id',
            'scope_of_work' => 'required|string',
            'estimasi_biaya' => 'required|numeric|min:0',
            'catatan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $ticket = TroubleTicket::findOrFail($request->trouble_ticket_id);

        if ($ticket->specialTeamAssignment()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket is already assigned to a special team'
            ], 400);
        }

        $team = SpecialTeam::findOrFail($request->special_team_id);
        if (!$team->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Special team is not active'
            ], 400);
        }

        $assignment = TtSpecialTeamAssignment::create([
            'trouble_ticket_id' => $request->trouble_ticket_id,
            'special_team_id' => $request->special_team_id,
            'assigned_by' => $user->id,
            'scope_of_work' => $request->scope_of_work,
            'estimasi_biaya' => $request->estimasi_biaya,
            'catatan' => $request->catatan,
            'status' => 'assigned',
            'assigned_at' => now()
        ]);

        $ticket->manager_operasional_id = $user->id;
        $ticket->save();

        $assignment->load([
            'troubleTicket:id,ticket_number,jenis_tt,deskripsi_masalah',
            'specialTeam:id,team_name,team_type',
            'assignedBy:id,name,email'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Special team assigned successfully',
            'data' => $assignment
        ], 201);
    }

    /**
     * Get all special team assignments.
     */
    public function assignments(Request $request)
    {
        $user = $request->user();

        $query = TtSpecialTeamAssignment::with([
            'troubleTicket:id,ticket_number,jenis_tt,deskripsi_masalah,status',
            'specialTeam:id,team_name,team_type,area',
            'assignedBy:id,name,email'
        ]);

        if ($user->role === 'manager_operasional_rss') {
            if ($request->get('mine_only', false)) {
                $query->where('assigned_by', $user->id);
            }
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('special_team_id')) {
            $query->where('special_team_id', $request->special_team_id);
        }

        if ($request->has('trouble_ticket_id')) {
            $query->where('trouble_ticket_id', $request->trouble_ticket_id);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('troubleTicket', function ($q) use ($search) {
                $q->where('ticket_number', 'like', '%' . $search . '%');
            });
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);
        $assignments = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $assignments
        ]);
    }

    /**
     * Display the specified assignment.
     */
    public function showAssignment($id)
    {
        $assignment = TtSpecialTeamAssignment::with([
            'troubleTicket:id,ticket_number,jenis_tt,judul_masalah,deskripsi_masalah,status,priority',
            'troubleTicket.site:id,site_id,site_name,area,region,alamat',
            'specialTeam:id,team_name,team_type,area,contact_person,contact_number',
            'assignedBy:id,name,email,no_hp'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $assignment
        ]);
    }

    /**
     * Update assignment status.
     */
    public function updateAssignmentStatus(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role !== 'manager_operasional_rss') {
            return response()->json([
                'success' => false,
                'message' => 'Only Manager Operasional RSS can update assignment status'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:assigned,on_progress,completed,cancelled',
            'catatan_progress' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $assignment = TtSpecialTeamAssignment::findOrFail($id);

        $assignment->status = $request->status;

        if ($request->has('catatan_progress')) {
            $assignment->catatan_progress = $request->catatan_progress;
        }

        if ($request->status === 'on_progress' && !$assignment->started_at) {
            $assignment->started_at = now();
        }

        if ($request->status === 'completed' && !$assignment->completed_at) {
            $assignment->completed_at = now();
        }

        $assignment->save();

        $assignment->load([
            'troubleTicket:id,ticket_number',
            'specialTeam:id,team_name,team_type'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Assignment status updated successfully',
            'data' => $assignment
        ]);
    }

    /**
     * Get dashboard statistics for special team assignments.
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $query = TtSpecialTeamAssignment::query();

        if ($user->role === 'manager_operasional_rss') {
            if ($request->get('mine_only', false)) {
                $query->where('assigned_by', $user->id);
            }
        }

        $totalAssignments = (clone $query)->count();
        $assigned = (clone $query)->where('status', 'assigned')->count();
        $onProgress = (clone $query)->where('status', 'on_progress')->count();
        $completed = (clone $query)->where('status', 'completed')->count();
        $cancelled = (clone $query)->where('status', 'cancelled')->count();

        $totalEstimatedCost = (clone $query)->sum('estimasi_biaya');
        $completedCost = (clone $query)->where('status', 'completed')->sum('estimasi_biaya');

        $byTeamType = (clone $query)
            ->join('special_teams', 'tt_special_team_assignments.special_team_id', '=', 'special_teams.id')
            ->selectRaw('special_teams.team_type, COUNT(*) as total, SUM(tt_special_team_assignments.estimasi_biaya) as total_cost')
            ->groupBy('special_teams.team_type')
            ->get();

        $recentAssignments = (clone $query)
            ->with([
                'troubleTicket:id,ticket_number,jenis_tt',
                'specialTeam:id,team_name,team_type'
            ])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $completedAssignments = (clone $query)
            ->where('status', 'completed')
            ->whereNotNull('assigned_at')
            ->whereNotNull('completed_at')
            ->get();

        $avgCompletionTime = 0;
        if ($completedAssignments->count() > 0) {
            $totalTime = 0;
            foreach ($completedAssignments as $assignment) {
                $totalTime += $assignment->assigned_at->diffInHours($assignment->completed_at);
            }
            $avgCompletionTime = round($totalTime / $completedAssignments->count(), 2);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => [
                    'total_assignments' => $totalAssignments,
                    'assigned' => $assigned,
                    'on_progress' => $onProgress,
                    'completed' => $completed,
                    'cancelled' => $cancelled,
                    'total_estimated_cost' => $totalEstimatedCost,
                    'completed_cost' => $completedCost,
                    'avg_completion_time_hours' => $avgCompletionTime
                ],
                'by_team_type' => $byTeamType,
                'recent_assignments' => $recentAssignments
            ]
        ]);
    }
}

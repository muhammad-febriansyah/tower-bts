<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TroubleTicket;
use App\Models\BudgetRequest;
use App\Models\User;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tickets' => TroubleTicket::count(),
            'open_tickets' => TroubleTicket::open()->count(),
            'completed_tickets' => TroubleTicket::where('status', 'completed')->count(),
            'total_budget_requests' => BudgetRequest::count(),
            'pending_budgets' => BudgetRequest::pending()->count(),
            'approved_budgets' => BudgetRequest::where('status', 'approved')->count(),
            'total_engineers' => User::engineers()->count(),
            'active_sites' => Site::active()->count(),
        ];

        $ticketsByStatus = TroubleTicket::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        $budgetsByStatus = BudgetRequest::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        return view('admin.reports.index', compact('stats', 'ticketsByStatus', 'budgetsByStatus'));
    }

    public function tickets(Request $request)
    {
        $query = TroubleTicket::with(['engineer', 'site']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $tickets = $query->latest()->paginate(20);

        return view('admin.reports.tickets', compact('tickets'));
    }

    public function budget(Request $request)
    {
        $query = BudgetRequest::with(['requester', 'troubleTicket']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $budgets = $query->latest()->paginate(20);
        $totalAmount = BudgetRequest::when($request->filled('status'), function ($q) use ($request) {
                return $q->where('status', $request->status);
            })
            ->when($request->filled('date_from'), function ($q) use ($request) {
                return $q->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($q) use ($request) {
                return $q->whereDate('created_at', '<=', $request->date_to);
            })
            ->sum('estimasi_biaya');

        return view('admin.reports.budget', compact('budgets', 'totalAmount'));
    }

    public function engineers(Request $request)
    {
        $engineers = User::engineers()
            ->withCount(['troubleTicketsAssigned', 'troubleTicketsAssigned as completed_tickets' => function ($query) {
                $query->where('status', 'completed');
            }])
            ->get();

        return view('admin.reports.engineers', compact('engineers'));
    }

    public function export(Request $request)
    {
        return back()->with('info', 'Fitur export akan segera tersedia.');
    }
}

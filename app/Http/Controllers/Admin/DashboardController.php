<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Site;
use App\Models\TroubleTicket;
use App\Models\BudgetRequest;
use App\Models\BudgetOperasional;
use App\Models\MbpRequest;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return $this->adminDashboard();
        }

        if (in_array($user->role, ['rss', 'manager_operasional_rss'])) {
            return $this->rssDashboard();
        }

        if ($user->role === 'hd_rss') {
            return $this->hdRssDashboard();
        }

        if (in_array($user->role, ['engineer', 'mitra'])) {
            return $this->engineerDashboard();
        }

        return view('dashboard');
    }

    private function adminDashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::active()->count(),
            'total_engineers' => User::engineers()->count(),
            'total_sites' => Site::count(),
            'active_sites' => Site::active()->count(),
            'total_trouble_tickets' => TroubleTicket::count(),
            'open_tickets' => TroubleTicket::open()->count(),
            'in_progress_tickets' => TroubleTicket::inProgress()->count(),
            'pending_budget_requests' => BudgetRequest::pending()->count(),
            'total_budget_operasional' => BudgetOperasional::sum('jumlah'),
            'active_mbp_requests' => MbpRequest::whereIn('status', ['assigned', 'on_progress'])->count(),
        ];

        $ticketsByStatus = TroubleTicket::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        $ticketsByType = TroubleTicket::select('jenis_tt', DB::raw('count(*) as total'))
            ->groupBy('jenis_tt')
            ->get()
            ->pluck('total', 'jenis_tt');

        $budgetRequestsByStatus = BudgetRequest::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        $usersByRole = User::select('role', DB::raw('count(*) as total'))
            ->groupBy('role')
            ->get()
            ->pluck('total', 'role');

        $recentTickets = TroubleTicket::with(['engineer', 'site'])
            ->latest()
            ->limit(5)
            ->get();

        $pendingBudgets = BudgetRequest::with(['requester', 'troubleTicket', 'asetLumpsum'])
            ->pending()
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'ticketsByStatus',
            'ticketsByType',
            'budgetRequestsByStatus',
            'usersByRole',
            'recentTickets',
            'pendingBudgets'
        ));
    }

    private function rssDashboard()
    {
        $user = auth()->user();
        $userArea = $user->area_kerja;

        $stats = [
            'pending_budget_requests' => BudgetRequest::pending()
                ->whereHas('requester', function ($query) use ($userArea) {
                    $query->where('area_kerja', $userArea);
                })
                ->count(),
            'approved_today' => BudgetRequest::where('status', 'approved')
                ->whereDate('updated_at', today())
                ->whereHas('requester', function ($query) use ($userArea) {
                    $query->where('area_kerja', $userArea);
                })
                ->count(),
            'total_transferred' => BudgetRequest::where('status', 'transferred')
                ->whereHas('requester', function ($query) use ($userArea) {
                    $query->where('area_kerja', $userArea);
                })
                ->count(),
            'total_trouble_tickets' => TroubleTicket::whereHas('engineer', function ($query) use ($userArea) {
                $query->where('area_kerja', $userArea);
            })
                ->orWhereHas('site', function ($query) use ($userArea) {
                    $query->where('area', $userArea);
                })
                ->count(),
            'open_tickets' => TroubleTicket::open()
                ->where(function ($query) use ($userArea) {
                    $query->whereHas('engineer', function ($q) use ($userArea) {
                        $q->where('area_kerja', $userArea);
                    })
                    ->orWhereHas('site', function ($q) use ($userArea) {
                        $q->where('area', $userArea);
                    });
                })
                ->count(),
            'in_progress_tickets' => TroubleTicket::inProgress()
                ->where(function ($query) use ($userArea) {
                    $query->whereHas('engineer', function ($q) use ($userArea) {
                        $q->where('area_kerja', $userArea);
                    })
                    ->orWhereHas('site', function ($q) use ($userArea) {
                        $q->where('area', $userArea);
                    });
                })
                ->count(),
            'active_mbp_requests' => MbpRequest::whereIn('status', ['assigned', 'on_progress'])
                ->whereHas('engineer', function ($query) use ($userArea) {
                    $query->where('area_kerja', $userArea);
                })
                ->count(),
            'total_engineers' => User::engineers()
                ->where('area_kerja', $userArea)
                ->count(),
        ];

        $pendingBudgets = BudgetRequest::with(['requester', 'troubleTicket', 'asetLumpsum'])
            ->pending()
            ->whereHas('requester', function ($query) use ($userArea) {
                $query->where('area_kerja', $userArea);
            })
            ->latest()
            ->limit(10)
            ->get();

        $recentBudgets = BudgetRequest::with(['requester', 'troubleTicket'])
            ->whereHas('requester', function ($query) use ($userArea) {
                $query->where('area_kerja', $userArea);
            })
            ->latest()
            ->limit(5)
            ->get();

        $budgetRequestsByStatus = BudgetRequest::select('status', DB::raw('count(*) as total'))
            ->whereHas('requester', function ($query) use ($userArea) {
                $query->where('area_kerja', $userArea);
            })
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        $ticketsByStatus = TroubleTicket::select('status', DB::raw('count(*) as total'))
            ->where(function ($query) use ($userArea) {
                $query->whereHas('engineer', function ($q) use ($userArea) {
                    $q->where('area_kerja', $userArea);
                })
                ->orWhereHas('site', function ($q) use ($userArea) {
                    $q->where('area', $userArea);
                });
            })
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        $recentTickets = TroubleTicket::with(['engineer', 'site'])
            ->where(function ($query) use ($userArea) {
                $query->whereHas('engineer', function ($q) use ($userArea) {
                    $q->where('area_kerja', $userArea);
                })
                ->orWhereHas('site', function ($q) use ($userArea) {
                    $q->where('area', $userArea);
                });
            })
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'pendingBudgets',
            'recentBudgets',
            'budgetRequestsByStatus',
            'ticketsByStatus',
            'recentTickets'
        ));
    }

    private function hdRssDashboard()
    {
        $stats = [
            'total_trouble_tickets' => TroubleTicket::count(),
            'open_tickets' => TroubleTicket::open()->count(),
            'assigned_tickets' => TroubleTicket::where('status', 'assigned')->count(),
            'in_progress_tickets' => TroubleTicket::inProgress()->count(),
            'active_mbp_requests' => MbpRequest::whereIn('status', ['assigned', 'on_progress'])->count(),
            'pending_mbp' => MbpRequest::where('status', 'submitted')->count(),
            'total_engineers' => User::engineers()->count(),
        ];

        $recentTickets = TroubleTicket::with(['engineer', 'site'])
            ->latest()
            ->limit(10)
            ->get();

        $ticketsByStatus = TroubleTicket::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        $recentMbp = MbpRequest::with('engineer')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'recentTickets',
            'ticketsByStatus',
            'recentMbp'
        ));
    }

    private function engineerDashboard()
    {
        $user = auth()->user();

        $stats = [
            'my_open_tickets' => TroubleTicket::where('engineer_id', $user->id)
                ->whereIn('status', ['assigned', 'in_progress'])
                ->count(),
            'my_completed_tickets' => TroubleTicket::where('engineer_id', $user->id)
                ->where('status', 'completed')
                ->count(),
            'my_budget_requests' => BudgetRequest::where('requester_id', $user->id)
                ->where('status', 'pending')
                ->count(),
            'my_approved_budgets' => BudgetRequest::where('requester_id', $user->id)
                ->where('status', 'approved')
                ->count(),
            'my_mbp_tasks' => MbpRequest::where('engineer_id', $user->id)
                ->whereIn('status', ['assigned', 'on_progress'])
                ->count(),
        ];

        $myTickets = TroubleTicket::with('site')
            ->where('engineer_id', $user->id)
            ->whereIn('status', ['assigned', 'in_progress'])
            ->latest()
            ->limit(10)
            ->get();

        $myBudgets = BudgetRequest::with('troubleTicket')
            ->where('requester_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'myTickets',
            'myBudgets'
        ));
    }
}

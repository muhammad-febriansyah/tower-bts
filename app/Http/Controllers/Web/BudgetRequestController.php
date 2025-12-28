<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use Illuminate\Http\Request;

class BudgetRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = BudgetRequest::with(['troubleTicket.site', 'requester', 'confirmer'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('request_number', 'like', "%{$search}%")
                    ->orWhere('detil_spesifikasi', 'like', "%{$search}%")
                    ->orWhereHas('requester', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $user = auth()->user();
        if (in_array($user->role, ['engineer', 'mitra'])) {
            $query->where('requested_by', $user->id);
        }

        $budgets = $query->paginate(20);

        return view('web.budgets.index', compact('budgets'));
    }

    public function show($id)
    {
        $budget = BudgetRequest::with([
            'troubleTicket.site',
            'requester',
            'confirmer',
            'budgetTransfer'
        ])->findOrFail($id);

        $user = auth()->user();
        if (in_array($user->role, ['engineer', 'mitra']) && $budget->requested_by !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat permintaan anggaran ini');
        }

        return view('web.budgets.show', compact('budget'));
    }
}

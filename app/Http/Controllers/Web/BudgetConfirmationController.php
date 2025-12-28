<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use Illuminate\Http\Request;

class BudgetConfirmationController extends Controller
{
    public function index(Request $request)
    {
        $query = BudgetRequest::with(['troubleTicket.site', 'requester', 'confirmer'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'pending');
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

        $budgets = $query->paginate(20);

        return view('admin.budget.confirmation', compact('budgets'));
    }

    public function show($id)
    {
        $budget = BudgetRequest::with([
            'troubleTicket.site',
            'troubleTicket.documentations',
            'requester',
            'confirmer',
            'budgetTransfer'
        ])->findOrFail($id);

        return view('admin.budget.detail', compact('budget'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'confirmation_notes' => 'nullable|string',
        ]);

        $budget = BudgetRequest::findOrFail($id);

        if ($budget->status !== 'pending') {
            return redirect()->back()->with('error', 'Permintaan anggaran sudah diproses sebelumnya');
        }

        $budget->update([
            'status' => 'approved',
            'confirmed_by' => auth()->id(),
            'confirmed_at' => now(),
            'confirmation_notes' => $request->confirmation_notes,
        ]);

        return redirect()->route('admin.budget.confirmation.index')
            ->with('success', 'Permintaan anggaran berhasil disetujui');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'confirmation_notes' => 'required|string',
        ]);

        $budget = BudgetRequest::findOrFail($id);

        if ($budget->status !== 'pending') {
            return redirect()->back()->with('error', 'Permintaan anggaran sudah diproses sebelumnya');
        }

        $budget->update([
            'status' => 'rejected',
            'confirmed_by' => auth()->id(),
            'confirmed_at' => now(),
            'confirmation_notes' => $request->confirmation_notes,
        ]);

        return redirect()->route('admin.budget.confirmation.index')
            ->with('success', 'Permintaan anggaran ditolak');
    }
}

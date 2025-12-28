<?php

namespace App\Http\Controllers;

use App\Models\BudgetRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BudgetController extends Controller
{
    /**
     * Display a listing of budget requests.
     */
    public function index(Request $request)
    {
        $query = BudgetRequest::with(['troubleTicket.site', 'requester', 'reviewer'])
            ->orderBy('created_at', 'desc');

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $budgetRequests = $query->paginate(20);

        return view('budgets.index', compact('budgetRequests'));
    }

    /**
     * Display the specified budget request.
     */
    public function show($id)
    {
        $budgetRequest = BudgetRequest::with([
            'troubleTicket.site',
            'troubleTicket.engineer',
            'requester',
            'reviewer'
        ])->findOrFail($id);

        return view('budgets.show', compact('budgetRequest'));
    }

    /**
     * Review budget request (approve or reject).
     */
    public function review(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'catatan_rss' => 'required_if:status,rejected|nullable|string'
        ]);

        $budgetRequest = BudgetRequest::findOrFail($id);

        if ($budgetRequest->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Permintaan anggaran sudah di-review sebelumnya');
        }

        $budgetRequest->status = $request->status;
        $budgetRequest->catatan_rss = $request->catatan_rss;
        $budgetRequest->reviewed_by = $request->user()->id;
        $budgetRequest->reviewed_at = now();
        $budgetRequest->save();

        $statusText = $request->status === 'approved' ? 'disetujui' : 'ditolak';

        return redirect()->route('budgets.show', $id)
            ->with('success', "Permintaan anggaran berhasil {$statusText}");
    }
}

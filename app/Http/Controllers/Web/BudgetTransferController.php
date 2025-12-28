<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BudgetTransfer;
use App\Models\BudgetRequest;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class BudgetTransferController extends Controller
{
    public function index(Request $request)
    {
        $query = BudgetTransfer::with(['budgetRequest.troubleTicket.site', 'fromRss', 'toEngineer'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transfer_number', 'like', "%{$search}%")
                    ->orWhereHas('budgetRequest', function ($q) use ($search) {
                        $q->where('request_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('toEngineer', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('transferred_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('transferred_at', '<=', $request->date_to);
        }

        $user = auth()->user();
        if (in_array($user->role, ['engineer', 'mitra'])) {
            $query->where('to_engineer_id', $user->id);
        } elseif ($user->role === 'rss') {
            $query->where('from_rss_id', $user->id);
        }

        $transfers = $query->paginate(20);

        $totalAmount = (clone $query)->sum('jumlah');

        return view('web.budget-transfers.index', compact('transfers', 'totalAmount'));
    }

    public function show($id)
    {
        $transfer = BudgetTransfer::with([
            'budgetRequest.troubleTicket.site',
            'budgetRequest.requester',
            'fromRss',
            'toEngineer'
        ])->findOrFail($id);

        $user = auth()->user();
        if (in_array($user->role, ['engineer', 'mitra']) && $transfer->to_engineer_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat transfer ini');
        }
        if ($user->role === 'rss' && $transfer->from_rss_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat transfer ini');
        }

        return view('web.budget-transfers.show', compact('transfer'));
    }

    public function create()
    {
        if (!in_array(auth()->user()->role, ['rss', 'manager_operasional_rss', 'admin'])) {
            abort(403, 'Unauthorized');
        }

        $budgetRequests = BudgetRequest::with(['troubleTicket.site', 'requester'])
            ->where('status', 'approved')
            ->whereDoesntHave('budgetTransfer')
            ->latest()
            ->get();

        return view('web.budget-transfers.create', compact('budgetRequests'));
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['rss', 'manager_operasional_rss', 'admin'])) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'budget_request_id' => 'required|exists:budget_requests,id',
            'jumlah' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        $budgetRequest = BudgetRequest::with('requester')->findOrFail($validated['budget_request_id']);

        if ($budgetRequest->budgetTransfer) {
            return redirect()->back()->with('error', 'Budget request sudah ditransfer sebelumnya');
        }

        if ($budgetRequest->status !== 'approved') {
            return redirect()->back()->with('error', 'Hanya budget yang sudah approved yang bisa ditransfer');
        }

        $year = date('Y');
        $month = date('m');
        $lastTransfer = BudgetTransfer::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastTransfer ? (int)substr($lastTransfer->transfer_number, -4) + 1 : 1;
        $transferNumber = sprintf('BT-%s%s-%04d', $year, $month, $sequence);

        $transfer = BudgetTransfer::create([
            'transfer_number' => $transferNumber,
            'budget_request_id' => $validated['budget_request_id'],
            'from_rss_id' => auth()->id(),
            'to_engineer_id' => $budgetRequest->requested_by,
            'jumlah' => $validated['jumlah'],
            'catatan' => $validated['catatan'],
            'transferred_at' => now(),
        ]);

        $budgetRequest->update(['status' => 'transferred']);

        // Send WhatsApp notification to recipient engineer
        $recipient = User::find($budgetRequest->requested_by);
        if ($recipient && $recipient->no_hp) {
            $waService = new WhatsAppService();
            $transfer->load('fromRss');
            $waService->notifyBudgetTransfer($transfer, $recipient);
        }

        return redirect()->route('budget-transfers.show', $transfer->id)
            ->with('success', 'Transfer budget berhasil dibuat');
    }
}

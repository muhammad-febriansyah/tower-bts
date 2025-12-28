<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\TroubleTicket;
use App\Models\Site;
use App\Models\TicketType;
use App\Exports\TicketsExport;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class TroubleTicketController extends Controller
{
    public function index(Request $request)
    {
        $query = TroubleTicket::with(['site', 'engineer', 'creator'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis_tt')) {
            $query->where('jenis_tt', $request->jenis_tt);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('judul_masalah', 'like', "%{$search}%")
                    ->orWhereHas('site', function ($q) use ($search) {
                        $q->where('site_name', 'like', "%{$search}%")
                          ->orWhere('site_id', 'like', "%{$search}%");
                    });
            });
        }

        $user = auth()->user();
        if (in_array($user->role, ['engineer', 'mitra'])) {
            $query->where('engineer_id', $user->id);
        }

        $tickets = $query->paginate(20);
        $ticketTypes = TicketType::active()->ordered()->get();

        return view('web.tickets.index', compact('tickets', 'ticketTypes'));
    }

    public function show($id)
    {
        $ticket = TroubleTicket::with([
            'site',
            'engineer',
            'creator',
            'budgetRequests',
            'documentations',
            'specialTeamAssignment.specialTeam'
        ])->findOrFail($id);

        $user = auth()->user();
        if (in_array($user->role, ['engineer', 'mitra']) && $ticket->engineer_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat tiket ini');
        }

        return view('web.tickets.show', compact('ticket'));
    }

    public function create()
    {
        if (!in_array(auth()->user()->role, ['hd_rss', 'admin'])) {
            abort(403, 'Hanya HD RSS dan Admin yang dapat membuat trouble ticket');
        }

        $sites = Site::active()->orderBy('site_name')->get();
        $engineers = \App\Models\User::whereIn('role', ['engineer', 'mitra'])
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();
        $ticketTypes = TicketType::active()->ordered()->get();

        return view('web.tickets.create', compact('sites', 'engineers', 'ticketTypes'));
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['hd_rss', 'admin'])) {
            abort(403, 'Hanya HD RSS dan Admin yang dapat membuat trouble ticket');
        }

        $validated = $request->validate([
            'site_id' => 'required|exists:sites,id',
            'jenis_tt' => 'required|exists:ticket_types,code',
            'judul_masalah' => 'required|string|max:255',
            'deskripsi_masalah' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical',
            'engineer_id' => 'nullable|exists:users,id',
            'work_start_time' => 'nullable|date_format:H:i',
            'work_end_time' => 'nullable|date_format:H:i',
        ]);

        $yearMonth = now()->format('Ym');
        $lastTicket = TroubleTicket::where('ticket_number', 'like', "TT-{$yearMonth}-%")
            ->orderBy('ticket_number', 'desc')
            ->first();

        if ($lastTicket) {
            $lastNumber = intval(substr($lastTicket->ticket_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        $ticketNumber = "TT-{$yearMonth}-{$newNumber}";

        $status = $request->filled('engineer_id') ? 'assigned' : 'pending';

        $ticket = TroubleTicket::create([
            'ticket_number' => $ticketNumber,
            'site_id' => $validated['site_id'],
            'jenis_tt' => $validated['jenis_tt'],
            'judul_masalah' => $validated['judul_masalah'],
            'deskripsi_masalah' => $validated['deskripsi_masalah'],
            'priority' => $validated['priority'],
            'prioritas' => $validated['priority'], // untuk backward compatibility
            'status' => $status,
            'engineer_id' => $validated['engineer_id'] ?? null,
            'assigned_at' => $request->filled('engineer_id') ? now() : null,
            'work_start_time' => $validated['work_start_time'] ?? null,
            'work_end_time' => $validated['work_end_time'] ?? null,
            'created_by' => auth()->id()
        ]);

        // Send WhatsApp notification if engineer is assigned
        if ($ticket->engineer_id) {
            $engineer = \App\Models\User::find($ticket->engineer_id);
            if ($engineer && $engineer->no_hp) {
                $waService = new WhatsAppService();
                $waService->notifyTicketAssignment($ticket, $engineer);
            }
        }

        return redirect()->route('tickets.show', $ticket->id)
            ->with('success', 'Trouble ticket berhasil dibuat');
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->only(['status', 'jenis_tt', 'search']);
        $filename = 'trouble-tickets-' . now()->format('Y-m-d-His') . '.xlsx';

        return Excel::download(new TicketsExport($filters), $filename);
    }

    public function exportPdf(Request $request)
    {
        $query = TroubleTicket::with(['site', 'engineer', 'creator', 'documentations']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis_tt')) {
            $query->where('jenis_tt', $request->jenis_tt);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('judul_masalah', 'like', "%{$search}%")
                  ->orWhere('site_name', 'like', "%{$search}%");
            });
        }

        $tickets = $query->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('web.tickets.pdf', compact('tickets'));
        $pdf->setPaper('a4', 'landscape');

        $filename = 'trouble-tickets-' . now()->format('Y-m-d-His') . '.pdf';

        return $pdf->download($filename);
    }
}

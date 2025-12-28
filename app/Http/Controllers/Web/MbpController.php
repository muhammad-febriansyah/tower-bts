<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\MbpRequest;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;

class MbpController extends Controller
{
    public function index(Request $request)
    {
        $query = MbpRequest::with(['site', 'hdRss', 'engineer'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('mbp_number', 'like', "%{$search}%")
                    ->orWhereHas('site', function ($q) use ($search) {
                        $q->where('site_id', 'like', "%{$search}%")
                            ->orWhere('site_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $user = auth()->user();
        if (in_array($user->role, ['engineer', 'mitra'])) {
            $query->where('engineer_id', $user->id);
        } elseif ($user->role === 'hd_rss') {
            $query->where('hd_rss_id', $user->id);
        }

        $mbpRequests = $query->paginate(20);

        return view('web.mbp.index', compact('mbpRequests'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'hd_rss') {
            abort(403, 'Unauthorized');
        }

        $sites = Site::orderBy('site_id')->get();
        $engineers = User::whereIn('role', ['engineer', 'mitra'])->orderBy('name')->get();

        return view('web.mbp.create', compact('sites', 'engineers'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'hd_rss') {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'site_id' => 'required|exists:sites,id',
            'keterangan_gangguan' => 'required|string',
            'engineer_id' => 'nullable|exists:users,id',
        ]);

        $year = date('Y');
        $month = date('m');
        $lastMbp = MbpRequest::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastMbp ? (int)substr($lastMbp->mbp_number, -4) + 1 : 1;
        $mbpNumber = sprintf('MBP-%s%s-%04d', $year, $month, $sequence);

        $mbp = MbpRequest::create([
            'mbp_number' => $mbpNumber,
            'site_id' => $validated['site_id'],
            'keterangan_gangguan' => $validated['keterangan_gangguan'],
            'status' => $validated['engineer_id'] ? 'assigned' : 'submitted',
            'hd_rss_id' => auth()->id(),
            'submitted_at' => now(),
            'engineer_id' => $validated['engineer_id'],
            'assigned_at' => $validated['engineer_id'] ? now() : null,
        ]);

        return redirect()->route('mbp.show', $mbp->id)
            ->with('success', 'Permintaan MBP berhasil dibuat');
    }

    public function show($id)
    {
        $mbp = MbpRequest::with(['site', 'hdRss', 'engineer', 'budgetOperasional'])
            ->findOrFail($id);

        $user = auth()->user();
        if (in_array($user->role, ['engineer', 'mitra']) && $mbp->engineer_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat permintaan MBP ini');
        }
        if ($user->role === 'hd_rss' && $mbp->hd_rss_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat permintaan MBP ini');
        }

        return view('web.mbp.show', compact('mbp'));
    }

    public function assign(Request $request, $id)
    {
        if (auth()->user()->role !== 'hd_rss') {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'engineer_id' => 'required|exists:users,id',
        ]);

        $mbp = MbpRequest::findOrFail($id);

        if ($mbp->status !== 'submitted') {
            return redirect()->back()->with('error', 'MBP request sudah di-assign sebelumnya');
        }

        $mbp->update([
            'engineer_id' => $validated['engineer_id'],
            'status' => 'assigned',
            'assigned_at' => now(),
        ]);

        return redirect()->back()->with('success', 'MBP request berhasil di-assign');
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BudgetOperasional;
use App\Models\BudgetRealisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BudgetRealisasiController extends Controller
{
    /**
     * Display a listing of budget realizations for the authenticated engineer.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = BudgetRealisasi::with([
            'budgetOperasional:id,kategori,jumlah',
            'engineer:id,name,email'
        ])->where('engineer_id', $user->id);

        if ($request->has('kategori_biaya')) {
            $query->where('kategori_biaya', $request->kategori_biaya);
        }

        if ($request->has('tanggal_from')) {
            $query->whereDate('tanggal_realisasi', '>=', $request->tanggal_from);
        }

        if ($request->has('tanggal_to')) {
            $query->whereDate('tanggal_realisasi', '<=', $request->tanggal_to);
        }

        if ($request->has('budget_operasional_id')) {
            $query->where('budget_operasional_id', $request->budget_operasional_id);
        }

        $sortBy = $request->get('sort_by', 'tanggal_realisasi');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);
        $realisasi = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $realisasi
        ]);
    }

    /**
     * Store a newly created budget realization.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'budget_operasional_id' => 'required|exists:budget_operasional,id',
            'kategori_biaya' => 'required|string|max:100',
            'jumlah' => 'required|numeric|min:0',
            'tanggal_realisasi' => 'required|date',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'foto_bukti' => 'nullable|image|mimes:jpeg,jpg,png|max:5120', // 5MB max
            'catatan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();

        $budgetOperasional = BudgetOperasional::findOrFail($request->budget_operasional_id);

        if ($budgetOperasional->engineer_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to use this budget'
            ], 403);
        }

        $budgetOperasional->load('realisasi');
        $totalRealisasi = $budgetOperasional->realisasi->sum('jumlah');
        $saldoSisa = $budgetOperasional->jumlah - $totalRealisasi;

        if ($request->jumlah > $saldoSisa) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient budget balance',
                'data' => [
                    'requested_amount' => $request->jumlah,
                    'available_balance' => $saldoSisa
                ]
            ], 400);
        }

        $fotoPath = null;
        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $fotoPath = $file->storeAs('budget_realisasi', $filename, 'public');
        }

        $realisasi = BudgetRealisasi::create([
            'budget_operasional_id' => $request->budget_operasional_id,
            'engineer_id' => $user->id,
            'kategori_biaya' => $request->kategori_biaya,
            'jumlah' => $request->jumlah,
            'tanggal_realisasi' => $request->tanggal_realisasi,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'foto_bukti' => $fotoPath,
            'catatan' => $request->catatan
        ]);

        $budgetOperasional->updateSaldo();

        $realisasi->load(['budgetOperasional', 'engineer:id,name,email']);

        return response()->json([
            'success' => true,
            'message' => 'Budget realization created successfully',
            'data' => $realisasi
        ], 201);
    }

    /**
     * Display the specified budget realization.
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $realisasi = BudgetRealisasi::with([
            'budgetOperasional:id,kategori,jumlah,tanggal_dropping',
            'engineer:id,name,email,no_hp'
        ])->findOrFail($id);

        if ($realisasi->engineer_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view this realization'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $realisasi
        ]);
    }

    /**
     * Update the specified budget realization.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'kategori_biaya' => 'sometimes|required|string|max:100',
            'jumlah' => 'sometimes|required|numeric|min:0',
            'tanggal_realisasi' => 'sometimes|required|date',
            'latitude' => 'sometimes|required|numeric|between:-90,90',
            'longitude' => 'sometimes|required|numeric|between:-180,180',
            'foto_bukti' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
            'catatan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $realisasi = BudgetRealisasi::findOrFail($id);

        if ($realisasi->engineer_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this realization'
            ], 403);
        }

        $oldJumlah = $realisasi->jumlah;
        $newJumlah = $request->get('jumlah', $oldJumlah);

        if ($newJumlah != $oldJumlah) {
            $budgetOperasional = $realisasi->budgetOperasional;
            $budgetOperasional->load('realisasi');

            $totalRealisasi = $budgetOperasional->realisasi->where('id', '!=', $realisasi->id)->sum('jumlah');
            $saldoSisa = $budgetOperasional->jumlah - $totalRealisasi;

            if ($newJumlah > $saldoSisa) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient budget balance for this update',
                    'data' => [
                        'requested_amount' => $newJumlah,
                        'available_balance' => $saldoSisa
                    ]
                ], 400);
            }
        }

        if ($request->hasFile('foto_bukti')) {
            if ($realisasi->foto_bukti) {
                Storage::disk('public')->delete($realisasi->foto_bukti);
            }

            $file = $request->file('foto_bukti');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $fotoPath = $file->storeAs('budget_realisasi', $filename, 'public');
            $realisasi->foto_bukti = $fotoPath;
        }

        if ($request->has('kategori_biaya')) {
            $realisasi->kategori_biaya = $request->kategori_biaya;
        }
        if ($request->has('jumlah')) {
            $realisasi->jumlah = $request->jumlah;
        }
        if ($request->has('tanggal_realisasi')) {
            $realisasi->tanggal_realisasi = $request->tanggal_realisasi;
        }
        if ($request->has('latitude')) {
            $realisasi->latitude = $request->latitude;
        }
        if ($request->has('longitude')) {
            $realisasi->longitude = $request->longitude;
        }
        if ($request->has('catatan')) {
            $realisasi->catatan = $request->catatan;
        }

        $realisasi->save();

        $realisasi->budgetOperasional->updateSaldo();

        $realisasi->load(['budgetOperasional', 'engineer:id,name,email']);

        return response()->json([
            'success' => true,
            'message' => 'Budget realization updated successfully',
            'data' => $realisasi
        ]);
    }

    /**
     * Remove the specified budget realization.
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $realisasi = BudgetRealisasi::findOrFail($id);

        if ($realisasi->engineer_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this realization'
            ], 403);
        }

        if ($realisasi->foto_bukti) {
            Storage::disk('public')->delete($realisasi->foto_bukti);
        }

        $budgetOperasional = $realisasi->budgetOperasional;
        $realisasi->delete();

        $budgetOperasional->updateSaldo();

        return response()->json([
            'success' => true,
            'message' => 'Budget realization deleted successfully'
        ]);
    }

    /**
     * Get dashboard statistics for budget realization.
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $query = BudgetRealisasi::where('engineer_id', $user->id)
            ->whereDate('tanggal_realisasi', '>=', $startDate)
            ->whereDate('tanggal_realisasi', '<=', $endDate);

        $realisasiList = $query->get();

        $totalRealisasi = $realisasiList->sum('jumlah');
        $totalTransaksi = $realisasiList->count();

        $byCategory = $realisasiList->groupBy('kategori_biaya')->map(function ($items, $kategori) {
            return [
                'kategori' => $kategori,
                'total' => $items->sum('jumlah'),
                'count' => $items->count(),
                'persentase' => 0 // Will calculate after
            ];
        })->values();

        if ($totalRealisasi > 0) {
            $byCategory = $byCategory->map(function ($item) use ($totalRealisasi) {
                $item['persentase'] = round(($item['total'] / $totalRealisasi) * 100, 2);
                return $item;
            });
        }

        $recentRealisasi = BudgetRealisasi::where('engineer_id', $user->id)
            ->with(['budgetOperasional:id,kategori'])
            ->orderBy('tanggal_realisasi', 'desc')
            ->limit(10)
            ->get();

        $dailyTrend = BudgetRealisasi::where('engineer_id', $user->id)
            ->whereDate('tanggal_realisasi', '>=', now()->subDays(7))
            ->selectRaw('DATE(tanggal_realisasi) as date, SUM(jumlah) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'period' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate
                ],
                'summary' => [
                    'total_realisasi' => $totalRealisasi,
                    'total_transaksi' => $totalTransaksi,
                    'rata_rata_per_transaksi' => $totalTransaksi > 0 ? round($totalRealisasi / $totalTransaksi, 2) : 0
                ],
                'by_category' => $byCategory,
                'recent_realisasi' => $recentRealisasi,
                'daily_trend' => $dailyTrend
            ]
        ]);
    }
}

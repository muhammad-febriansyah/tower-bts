<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BudgetOperasional;
use Illuminate\Http\Request;

class BudgetOperasionalController extends Controller
{
    /**
     * Display a listing of operational budgets for the authenticated engineer.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = BudgetOperasional::with(['engineer:id,name,email'])
            ->where('engineer_id', $user->id);

        if ($request->has('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->has('tanggal_dropping_from')) {
            $query->whereDate('tanggal_dropping', '>=', $request->tanggal_dropping_from);
        }

        if ($request->has('tanggal_dropping_to')) {
            $query->whereDate('tanggal_dropping', '<=', $request->tanggal_dropping_to);
        }

        $sortBy = $request->get('sort_by', 'tanggal_dropping');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);
        $budgets = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $budgets
        ]);
    }

    /**
     * Display the specified operational budget.
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $budget = BudgetOperasional::with([
            'engineer:id,name,email,no_hp',
            'realisasi' => function ($query) {
                $query->orderBy('tanggal_realisasi', 'desc');
            }
        ])->findOrFail($id);

        if ($budget->engineer_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to view this budget'
            ], 403);
        }

        $totalRealisasi = $budget->realisasi->sum('jumlah');
        $saldoSisa = $budget->jumlah - $totalRealisasi;

        $budgetData = $budget->toArray();
        $budgetData['statistics'] = [
            'total_realisasi' => $totalRealisasi,
            'saldo_sisa' => $saldoSisa,
            'persentase_terpakai' => $budget->jumlah > 0 ? round(($totalRealisasi / $budget->jumlah) * 100, 2) : 0,
            'jumlah_transaksi' => $budget->realisasi->count()
        ];

        return response()->json([
            'success' => true,
            'data' => $budgetData
        ]);
    }

    /**
     * Get dashboard statistics for operational budget.
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $budgets = BudgetOperasional::where('engineer_id', $user->id)->get();

        $totalBudget = $budgets->sum('jumlah');
        $totalRealisasi = 0;

        foreach ($budgets as $budget) {
            $budget->load('realisasi');
            $totalRealisasi += $budget->realisasi->sum('jumlah');
        }

        $saldoTotal = $totalBudget - $totalRealisasi;

        $budgetByCategory = $budgets->groupBy('kategori')->map(function ($items, $kategori) {
            $total = $items->sum('jumlah');
            $realisasi = 0;
            foreach ($items as $item) {
                $item->load('realisasi');
                $realisasi += $item->realisasi->sum('jumlah');
            }
            return [
                'kategori' => $kategori,
                'total_budget' => $total,
                'total_realisasi' => $realisasi,
                'saldo' => $total - $realisasi,
                'count' => $items->count()
            ];
        })->values();

        $recentBudgets = BudgetOperasional::where('engineer_id', $user->id)
            ->with(['engineer:id,name'])
            ->orderBy('tanggal_dropping', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => [
                    'total_budget' => $totalBudget,
                    'total_realisasi' => $totalRealisasi,
                    'saldo_total' => $saldoTotal,
                    'persentase_terpakai' => $totalBudget > 0 ? round(($totalRealisasi / $totalBudget) * 100, 2) : 0,
                    'total_dropping' => $budgets->count()
                ],
                'by_category' => $budgetByCategory,
                'recent_budgets' => $recentBudgets
            ]
        ]);
    }
}

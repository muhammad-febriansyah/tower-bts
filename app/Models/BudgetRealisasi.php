<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetRealisasi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'budget_realisasi';

    protected $fillable = [
        'realisasi_number',
        'budget_operasional_id',
        'kategori_biaya',
        'jumlah',
        'keterangan',
        'latitude',
        'longitude',
        'lokasi_name',
        'foto_bukti',
        'nota_bukti',
        'tanggal_realisasi',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'foto_bukti' => 'array',
            'tanggal_realisasi' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function budgetOperasional()
    {
        return $this->belongsTo(BudgetOperasional::class, 'budget_operasional_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeByBudget($query, $budgetId)
    {
        return $query->where('budget_operasional_id', $budgetId);
    }

    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori_biaya', $kategori);
    }

    public function scopeByCreator($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_realisasi', [$startDate, $endDate]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetOperasional extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'budget_operasional';

    protected $fillable = [
        'budget_number',
        'engineer_id',
        'kategori',
        'jumlah',
        'saldo_sisa',
        'tanggal_dropping',
        'keterangan',
        'dropped_by',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'saldo_sisa' => 'decimal:2',
            'tanggal_dropping' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function engineer()
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function dropper()
    {
        return $this->belongsTo(User::class, 'dropped_by');
    }

    public function realisasi()
    {
        return $this->hasMany(BudgetRealisasi::class, 'budget_operasional_id');
    }

    public function scopeByEngineer($query, $engineerId)
    {
        return $query->where('engineer_id', $engineerId);
    }

    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    public function scopeHasSaldo($query)
    {
        return $query->where('saldo_sisa', '>', 0);
    }

    public function updateSaldo()
    {
        $totalRealisasi = $this->realisasi()->sum('jumlah');
        $this->saldo_sisa = $this->jumlah - $totalRealisasi;
        $this->save();
    }
}

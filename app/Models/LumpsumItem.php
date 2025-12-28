<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LumpsumItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'regional',
        'nilai_per_bulan',
        'nilai_per_tahun',
        'is_active',
    ];

    protected $casts = [
        'nilai_per_bulan' => 'decimal:2',
        'nilai_per_tahun' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get budget requests that use this lumpsum item
     */
    public function budgetRequests()
    {
        return $this->hasMany(BudgetRequest::class);
    }
}

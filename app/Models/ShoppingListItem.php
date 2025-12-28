<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShoppingListItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_cor',
        'deskripsi_pekerjaan',
        'satuan',
        'regional',
        'harga_material',
        'harga_jasa',
        'harga_total',
        'is_active',
    ];

    protected $casts = [
        'harga_material' => 'decimal:2',
        'harga_jasa' => 'decimal:2',
        'harga_total' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get budget requests that use this shopping list item
     */
    public function budgetRequests()
    {
        return $this->hasMany(BudgetRequest::class);
    }
}

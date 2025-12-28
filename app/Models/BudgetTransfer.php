<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetTransfer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'transfer_number',
        'budget_request_id',
        'from_rss_id',
        'to_engineer_id',
        'jumlah',
        'catatan',
        'transferred_at',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'transferred_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function budgetRequest()
    {
        return $this->belongsTo(BudgetRequest::class, 'budget_request_id');
    }

    public function fromRss()
    {
        return $this->belongsTo(User::class, 'from_rss_id');
    }

    public function toEngineer()
    {
        return $this->belongsTo(User::class, 'to_engineer_id');
    }

    public function scopeByRss($query, $rssId)
    {
        return $query->where('from_rss_id', $rssId);
    }

    public function scopeByEngineer($query, $engineerId)
    {
        return $query->where('to_engineer_id', $engineerId);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('transferred_at', [$startDate, $endDate]);
    }
}

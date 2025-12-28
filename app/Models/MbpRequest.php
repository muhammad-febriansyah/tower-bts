<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MbpRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'mbp_number',
        'site_id',
        'keterangan_gangguan',
        'status',
        'hd_rss_id',
        'submitted_at',
        'engineer_id',
        'budget_operasional_id',
        'assigned_at',
        'latitude_setup',
        'longitude_setup',
        'setup_at',
        'foto_instalasi',
        'catatan_engineer',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'assigned_at' => 'datetime',
            'setup_at' => 'datetime',
            'completed_at' => 'datetime',
            'latitude_setup' => 'decimal:8',
            'longitude_setup' => 'decimal:8',
            'foto_instalasi' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function hdRss()
    {
        return $this->belongsTo(User::class, 'hd_rss_id');
    }

    public function engineer()
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function budgetOperasional()
    {
        return $this->belongsTo(BudgetOperasional::class, 'budget_operasional_id');
    }

    public function scopeRequested($query)
    {
        return $query->where('status', 'requested');
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopeAssigned($query)
    {
        return $query->where('status', 'assigned');
    }

    public function scopeOnProgress($query)
    {
        return $query->where('status', 'on_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeByEngineer($query, $engineerId)
    {
        return $query->where('engineer_id', $engineerId);
    }

    public function scopeBySite($query, $siteId)
    {
        return $query->where('site_id', $siteId);
    }
}

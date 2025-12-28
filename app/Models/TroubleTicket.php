<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TroubleTicket extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ticket_number',
        'judul_masalah',
        'jenis_tt',
        'deskripsi_masalah',
        'lokasi',
        'site_id',
        'site_name',
        'status',
        'prioritas',
        'priority',
        'estimated_budget',
        'engineer_id',
        'created_by',
        'assigned_at',
        'started_at',
        'completed_at',
        'work_start_time',
        'work_end_time',
        'foto_before',
        'foto_after',
        'catatan_engineer',
    ];

    protected function casts(): array
    {
        return [
            'estimated_budget' => 'decimal:2',
            'assigned_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function engineer()
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id', 'id');
    }

    public function budgetRequests()
    {
        return $this->hasMany(BudgetRequest::class, 'trouble_ticket_id');
    }

    public function documentations()
    {
        return $this->hasMany(TtDocumentation::class, 'trouble_ticket_id');
    }

    public function managerOperasional()
    {
        return $this->belongsTo(User::class, 'manager_operasional_id');
    }

    public function specialTeamAssignment()
    {
        return $this->hasOne(TtSpecialTeamAssignment::class, 'trouble_ticket_id');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByJenisTT($query, $jenis)
    {
        return $query->where('jenis_tt', $jenis);
    }

    public function scopeByPrioritas($query, $prioritas)
    {
        return $query->where('prioritas', $prioritas);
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

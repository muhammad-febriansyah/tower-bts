<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TtSpecialTeamAssignment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'trouble_ticket_id',
        'special_team_id',
        'assigned_by',
        'estimasi_biaya',
        'scope_pekerjaan',
        'status',
        'assigned_at',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'estimasi_biaya' => 'decimal:2',
            'assigned_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function troubleTicket()
    {
        return $this->belongsTo(TroubleTicket::class, 'trouble_ticket_id');
    }

    public function specialTeam()
    {
        return $this->belongsTo(SpecialTeam::class, 'special_team_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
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

    public function scopeByTroubleTicket($query, $ttId)
    {
        return $query->where('trouble_ticket_id', $ttId);
    }

    public function scopeBySpecialTeam($query, $teamId)
    {
        return $query->where('special_team_id', $teamId);
    }
}

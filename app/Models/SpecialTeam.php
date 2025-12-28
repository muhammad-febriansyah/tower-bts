<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpecialTeam extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'team_name',
        'team_type',
        'area_kerja',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function assignments()
    {
        return $this->hasMany(TtSpecialTeamAssignment::class, 'special_team_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCivil($query)
    {
        return $query->where('team_type', 'civil');
    }

    public function scopeElektrik($query)
    {
        return $query->where('team_type', 'elektrik');
    }

    public function scopeMekanikal($query)
    {
        return $query->where('team_type', 'mekanikal');
    }

    public function scopeByArea($query, $area)
    {
        return $query->where('area_kerja', $area);
    }
}

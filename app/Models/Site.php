<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Site extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'site_id',
        'site_name',
        'area',
        'region',
        'alamat',
        'latitude',
        'longitude',
        'status',
        'pic_engineer_id',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function picEngineer()
    {
        return $this->belongsTo(User::class, 'pic_engineer_id');
    }

    public function asetLumpsum()
    {
        return $this->hasMany(AsetLumpsum::class, 'site_id', 'site_id');
    }

    public function troubleTickets()
    {
        return $this->hasMany(TroubleTicket::class, 'site_id', 'site_id');
    }

    public function mbpRequests()
    {
        return $this->hasMany(MbpRequest::class, 'site_id', 'site_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeMaintenance($query)
    {
        return $query->where('status', 'maintenance');
    }

    public function scopeByArea($query, $area)
    {
        return $query->where('area', $area);
    }

    public function scopeByRegion($query, $region)
    {
        return $query->where('region', $region);
    }
}

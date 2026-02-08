<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceSowItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'maintenance_order_id',
        'category',
        'item_code',
        'item_name',
        'item_icon',
        'is_completed',
        'completed_at',
        'order_index',
    ];

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
            'order_index' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    // Relationships
    public function maintenanceOrder()
    {
        return $this->belongsTo(MaintenanceOrder::class);
    }

    public function evidences()
    {
        return $this->hasMany(MaintenanceEvidence::class, 'sow_item_id');
    }

    // Scopes
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    public function scopePending($query)
    {
        return $query->where('is_completed', false);
    }

    public function scopeMoSite($query)
    {
        return $query->where('category', 'mo_site');
    }

    public function scopeMoTenant($query)
    {
        return $query->where('category', 'mo_tenant');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order_index');
    }
}

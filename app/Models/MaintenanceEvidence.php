<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MaintenanceEvidence extends Model
{
    use HasFactory;

    protected $fillable = [
        'maintenance_order_id',
        'sow_item_id',
        'evidence_type',
        'file_path',
        'file_type',
        'is_draft',
        'synced_at',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'is_draft' => 'boolean',
            'synced_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    // Relationships
    public function maintenanceOrder()
    {
        return $this->belongsTo(MaintenanceOrder::class);
    }

    public function sowItem()
    {
        return $this->belongsTo(MaintenanceSowItem::class, 'sow_item_id');
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('is_draft', true);
    }

    public function scopeSynced($query)
    {
        return $query->where('is_draft', false)->whereNotNull('synced_at');
    }

    // Accessors
    public function getFileUrlAttribute()
    {
        if ($this->file_path) {
            return Storage::url($this->file_path);
        }
        return null;
    }

    // Helper method to mark as synced
    public function markAsSynced()
    {
        $this->update([
            'is_draft' => false,
            'synced_at' => now(),
        ]);
    }
}

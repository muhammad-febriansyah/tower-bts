<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AsetLumpsum extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'aset_lumpsum';

    protected $fillable = [
        'site_id',
        'site_name',
        'merk',
        'jenis',
        'serial_number',
        'foto_awal',
        'status',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id', 'site_id');
    }

    public function budgetRequests()
    {
        return $this->hasMany(BudgetRequest::class, 'aset_lumpsum_id');
    }

    public function documentations()
    {
        return $this->hasMany(PmDocumentation::class, 'aset_lumpsum_id');
    }

    public function scopeBaik($query)
    {
        return $query->where('status', 'baik');
    }

    public function scopeRusak($query)
    {
        return $query->where('status', 'rusak');
    }

    public function scopeBySite($query, $siteId)
    {
        return $query->where('site_id', $siteId);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PmDocumentation extends Model
{
    use HasFactory;

    protected $fillable = [
        'aset_lumpsum_id',
        'tipe',
        'file_path',
        'file_name',
        'keterangan',
        'latitude',
        'longitude',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function asetLumpsum()
    {
        return $this->belongsTo(AsetLumpsum::class, 'aset_lumpsum_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopeFoto($query)
    {
        return $query->where('tipe', 'foto');
    }

    public function scopeVideo($query)
    {
        return $query->where('tipe', 'video');
    }

    public function scopeDocument($query)
    {
        return $query->where('tipe', 'document');
    }

    public function scopeByAsetLumpsum($query, $asetId)
    {
        return $query->where('aset_lumpsum_id', $asetId);
    }
}

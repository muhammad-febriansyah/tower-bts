<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'request_number',
        'referensi_type',
        'referensi_id',
        'trouble_ticket_id',
        'aset_lumpsum_id',
        'lumpsum_item_id',
        'shopping_list_item_id',
        'quantity',
        'detil_spesifikasi',
        'photos',
        'estimasi_biaya',
        'status',
        'catatan_rss',
        'requested_by',
        'reviewed_by',
        'reviewed_at',
        'confirmed_by',
        'confirmed_at',
        'confirmation_notes',
    ];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'estimasi_biaya' => 'decimal:2',
            'reviewed_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function confirmer()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function troubleTicket()
    {
        return $this->belongsTo(TroubleTicket::class, 'trouble_ticket_id');
    }

    public function asetLumpsum()
    {
        return $this->belongsTo(AsetLumpsum::class, 'aset_lumpsum_id');
    }

    public function lumpsumItem()
    {
        return $this->belongsTo(LumpsumItem::class, 'lumpsum_item_id');
    }

    public function shoppingListItem()
    {
        return $this->belongsTo(ShoppingListItem::class, 'shopping_list_item_id');
    }

    public function referensi()
    {
        return $this->morphTo();
    }

    public function budgetTransfer()
    {
        return $this->hasOne(BudgetTransfer::class, 'budget_request_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeTransferred($query)
    {
        return $query->where('status', 'transferred');
    }

    public function scopeByRequester($query, $userId)
    {
        return $query->where('requested_by', $userId);
    }
}

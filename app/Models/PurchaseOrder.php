<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'created_by',
    'supplier',
    'total_amount',
    'requires_approval',
    'status',
    'approved_by',
    'approved_at',
    'received_at',
])]
class PurchaseOrder extends Model
{
    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'requires_approval' => 'boolean',
            'approved_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
}

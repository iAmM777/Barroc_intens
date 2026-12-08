<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'invoice_number',
    'customer_id',
    'contract_id',
    'order_id',
    'period_start',
    'period_end',
    'amount_excl_vat',
    'vat_percentage',
    'total_amount',
    'status',
    'sent_at',
    'paid_at',
    'paid_marked_by',
    'last_reminder_sent_at',
])]
class Invoice extends Model
{
    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'amount_excl_vat' => 'decimal:2',
            'vat_percentage' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'sent_at' => 'datetime',
            'paid_at' => 'datetime',
            'last_reminder_sent_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function paidMarker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_marked_by')->withTrashed();
    }
}

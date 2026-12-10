<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['customer_id', 'created_by', 'previous_contract_id', 'intake_notes', 'payment_interval', 'status', 'sent_at', 'grind_type', 'one_time_total', 'monthly_total', 'pricing_snapshot'])]
#[Hidden(['signing_token_hash'])]
class Quote extends Model
{
    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'one_time_total' => 'decimal:2',
            'monthly_total' => 'decimal:2',
            'pricing_snapshot' => 'array',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function previousContract(): BelongsTo
    {
        return $this->belongsTo(Contract::class, 'previous_contract_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }
}

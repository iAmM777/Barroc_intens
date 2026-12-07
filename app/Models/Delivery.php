<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_id',
    'customer_confirmed',
    'customer_confirmed_at',
    'status',
    'scheduled_date',
    'delivered_at',
    'signed_by_customer',
])]
class Delivery extends Model
{
    protected function casts(): array
    {
        return [
            'customer_confirmed' => 'boolean',
            'customer_confirmed_at' => 'datetime',
            'scheduled_date' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function maintenanceAppointments(): HasMany
    {
        return $this->hasMany(MaintenanceAppointment::class);
    }
}

<?php

namespace App\Models;

use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'company_name',
    'contact_name',
    'email',
    'phone',
    'kvk_number',
    'vat_number',
    'billing_street',
    'billing_postal_code',
    'billing_city',
    'delivery_street',
    'delivery_postal_code',
    'delivery_city',
    'payment_method',
    'status',
    'bkr_status',
    'bkr_checked_at',
    'bkr_checked_by',
])]
class Customer extends Model
{
    /** @use HasFactory<CustomerFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'bkr_checked_at' => 'datetime',
        ];
    }

    public function bkrChecker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bkr_checked_by')->withTrashed();
    }

    public function notes(): HasMany
    {
        return $this->hasMany(CustomerNote::class);
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function maintenanceTickets(): HasMany
    {
        return $this->hasMany(MaintenanceTicket::class);
    }

    public function maintenanceAppointments(): HasMany
    {
        return $this->hasMany(MaintenanceAppointment::class);
    }
}

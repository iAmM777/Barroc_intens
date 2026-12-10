<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['department_id', 'name', 'email', 'password', 'is_manager', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_manager' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function dashboardRouteName(): string
    {
        return $this->department->dashboardRouteName();
    }

    public function canManageQuotes(): bool
    {
        return $this->is_manager || $this->department->name === 'Sales';
    }

    public function customerNotes(): HasMany
    {
        return $this->hasMany(CustomerNote::class);
    }

    public function bkrChecks(): HasMany
    {
        return $this->hasMany(Customer::class, 'bkr_checked_by');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class, 'created_by');
    }

    public function paidInvoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'paid_marked_by');
    }

    public function createdPurchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'created_by');
    }

    public function approvedPurchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'approved_by');
    }

    public function reportedMaintenanceTickets(): HasMany
    {
        return $this->hasMany(MaintenanceTicket::class, 'reported_by');
    }

    public function technicianAppointments(): HasMany
    {
        return $this->hasMany(MaintenanceAppointment::class, 'technician_id');
    }

    public function plannedAppointments(): HasMany
    {
        return $this->hasMany(MaintenanceAppointment::class, 'planner_id');
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'technician_id');
    }
}

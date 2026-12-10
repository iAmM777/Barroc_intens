<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'appointment_id',
    'technician_id',
    'work_performed',
    'inspection_passed',
    'customer_signature',
    'completed_at',
])]
class WorkOrder extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'inspection_passed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(MaintenanceAppointment::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id')->withTrashed();
    }

    public function parts(): HasMany
    {
        return $this->hasMany(WorkOrderPart::class);
    }
}

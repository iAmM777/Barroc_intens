<?php

namespace App\Models;

use Database\Factories\DepartmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class Department extends Model
{
    /** @use HasFactory<DepartmentFactory> */
    use HasFactory;

    /**
     * Dashboard route names, keyed by department name.
     *
     * @var array<string, string>
     */
    public const DASHBOARD_ROUTES = [
        'Management' => 'management.dashboard',
        'Finance' => 'finance.dashboard',
        'Sales' => 'sales.dashboard',
        'Inkoop' => 'inkoop.dashboard',
        'Maintenance' => 'maintenance.dashboard',
    ];

    public function dashboardRouteName(): string
    {
        return self::DASHBOARD_ROUTES[$this->name] ?? 'dashboard';
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}

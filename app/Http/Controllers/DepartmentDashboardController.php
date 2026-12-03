<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DepartmentDashboardController extends Controller
{
    /**
     * Show the dashboard of a department.
     */
    public function __invoke(string $department): View
    {
        return view('dashboards.department', ['department' => $department]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    /**
     * Show an overview of all departments and their employees.
     */
    public function __invoke(): View
    {
        return view('departments.index', [
            'departments' => Department::with(['users' => fn ($query) => $query->orderBy('name')])
                ->withCount('users')
                ->orderBy('name')
                ->get(),
        ]);
    }
}

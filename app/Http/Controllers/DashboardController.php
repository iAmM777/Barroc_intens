<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Send the user to the dashboard of their own department.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        $routeName = $request->user()->dashboardRouteName();

        if ($routeName === 'dashboard') {
            return view('dashboard');
        }

        return redirect()->route($routeName);
    }
}

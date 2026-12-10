<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DepartmentDashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\Sales\OfferController;
use App\Models\Department;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    foreach (Department::DASHBOARD_ROUTES as $department => $routeName) {
        Route::get('/'.strtolower($department), DepartmentDashboardController::class)
            ->defaults('department', $department)
            ->middleware('department:'.$department)
            ->name($routeName);
    }

    Route::middleware('department:Finance')->prefix('finance')->name('finance.')->group(function () {
        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::post('/invoices/{invoice}/paid', [InvoiceController::class, 'markPaid'])->name('invoices.paid');
        Route::post('/invoices/{invoice}/reminder', [InvoiceController::class, 'sendReminder'])->name('invoices.reminder');
    });

    Route::middleware('can:manage-accounts')->group(function () {
        Route::get('/departments', DepartmentController::class)->name('departments.index');
    });

    Route::middleware('can:manage-accounts')->prefix('accounts')->name('accounts.')->group(function () {
        Route::get('/', [AccountController::class, 'index'])->name('index');
        Route::get('/create', [AccountController::class, 'create'])->name('create');
        Route::post('/', [AccountController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [AccountController::class, 'edit'])->name('edit');
        Route::put('/{user}', [AccountController::class, 'update'])->name('update');
        Route::delete('/{user}', [AccountController::class, 'destroy'])->name('destroy');
    });
});

Route::middleware('auth')->group(function () {
    Route::resource('customers', CustomerController::class)->only(['index', 'show', 'create', 'store']);
    Route::post('/customers/{customer}/notes', [CustomerController::class, 'storeNote'])->name('customers.notes.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');

    Route::middleware('department:Sales')->prefix('quotes')->name('quotes.')->group(function () {
        Route::get('/', [QuoteController::class, 'index'])->name('index');
        Route::get('/create', [QuoteController::class, 'create'])->name('create');
        Route::post('/preview', [QuoteController::class, 'preview'])->name('preview');
        Route::post('/', [QuoteController::class, 'store'])->name('store');
        Route::get('/{quote}', [QuoteController::class, 'show'])->name('show');
        Route::post('/{quote}/send', [QuoteController::class, 'send'])->name('send');
    });
});

Route::middleware(['auth', 'verified', 'department:Sales'])
    ->prefix('sales/offers')
    ->name('sales.offers.')
    ->group(function () {
        Route::get('/', [OfferController::class, 'index'])->name('index');
        Route::get('/create', [OfferController::class, 'create'])->name('create');
        Route::post('/', [OfferController::class, 'store'])->name('store');
        Route::get('/{quote}', [OfferController::class, 'show'])->name('show');
        Route::post('/{quote}/send', [OfferController::class, 'send'])->name('send');
    });

Route::get('/offers/{quote}/sign/{token}', [OfferController::class, 'signing'])
    ->name('offers.sign');
Route::post('/offers/{quote}/sign/{token}', [OfferController::class, 'sign'])
    ->middleware('throttle:10,1')
    ->name('offers.sign.store');
Route::post('/offers/{quote}/reject/{token}', [OfferController::class, 'reject'])
    ->middleware('throttle:10,1')
    ->name('offers.sign.reject');

require __DIR__.'/auth.php';

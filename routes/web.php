<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('customer.dashboard');
    }
    return redirect('/login');
})->middleware(['auth', 'verified'])->name('dashboard');

// Customer Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/customer/dashboard', [PaymentController::class, 'customerDashboard'])->name('customer.dashboard');
    Route::post('/pay', [PaymentController::class, 'initiateStkPush'])->name('pay');
    Route::get('/payment-history', [PaymentController::class, 'paymentHistory'])->name('payment.history');
});

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/snacks', [AdminController::class, 'snacks'])->name('snacks');
    Route::post('/snacks', [AdminController::class, 'storeSnack'])->name('snacks.store');
    Route::put('/snacks/{snack}', [AdminController::class, 'updateSnack'])->name('snacks.update');
    Route::put('/snacks/{snack}/stock', [AdminController::class, 'updateStock'])->name('snacks.update-stock');
    Route::delete('/snacks/{snack}', [AdminController::class, 'deleteSnack'])->name('snacks.delete');
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
});

// M-Pesa Callback Route (should be publicly accessible)
Route::post('/mpesa/callback', [PaymentController::class, 'handleCallback'])->name('mpesa.callback');

require __DIR__.'/auth.php';
<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|-------------------------
| HOME
|-------------------------
*/
Route::get('/', [ProductController::class, 'index']);

/*
|-------------------------
| PRODUCT CRUD
|-------------------------
*/
Route::resource('products', ProductController::class);

/*
|-------------------------
| DASHBOARD
|-------------------------
*/
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\IncomeController;

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|-------------------------
| CHECKOUT
|-------------------------
*/
Route::get('/checkout', [CheckoutController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('checkout');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('checkout.store');

Route::get('/checkout/success', [CheckoutController::class, 'success'])
    ->middleware(['auth', 'verified'])
    ->name('checkout.success');

/*
|-------------------------
| ADMIN - INCOME
|-------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/income', [IncomeController::class, 'index'])
        ->name('admin.income');
});


/*
|-------------------------
| PROFILE
|-------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
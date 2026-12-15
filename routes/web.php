<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\Admin\ProductController;
use App\Models\Sale;


Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/', [SaleController::class, 'pos'])->name('pos.index');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
});


Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/sales', [SaleController::class, 'index'])->name('sales');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{product}', [ProductController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroyProduct'])->name('products.destroy');

    Route::post('/toppings', [ProductController::class, 'storeTopping'])->name('toppings.store');
    Route::delete('/toppings/{topping}', [ProductController::class, 'destroyTopping'])->name('toppings.destroy');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

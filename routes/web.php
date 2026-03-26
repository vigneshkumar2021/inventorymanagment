<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/stocks', [\App\Http\Controllers\StockWebController::class, 'index'])->name('stocks.index');
    Route::post('/stocks', [\App\Http\Controllers\StockWebController::class, 'store'])->name('stocks.store');
    Route::post('/products', [\App\Http\Controllers\StockWebController::class, 'storeProduct'])->name('products.store');
    Route::post('/products/{product}', [\App\Http\Controllers\StockWebController::class, 'updateProduct'])->name('products.update');
    Route::post('/products/{product}/delete', [\App\Http\Controllers\StockWebController::class, 'deleteProduct'])->name('products.delete');
});

require __DIR__.'/auth.php';

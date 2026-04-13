<?php

use App\Http\Controllers\AdminController;


// Admin routes
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin');
    Route::post('/store', [AdminController::class, 'store'])->name('admin.store');
    Route::put('/{room}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/{room}', [AdminController::class, 'destroy'])->name('admin.destroy');
});

require __DIR__.'/auth.php';
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TamuController;
use App\Models\Tamu;
use Illuminate\Support\Facades\Route;

Route::get('/', [TamuController::class, 'index'])->name('tamu.form');
Route::post('/tamu', [TamuController::class, 'store'])->name('tamu.store');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/admin/tamu', [TamuController::class, 'indexAdmin'])->name('tamu.index');
    Route::get('/admin/tamu/{id}/edit', [TamuController::class, 'edit'])->name('tamu.edit');
    Route::put('/admin/tamu/{id}', [TamuController::class, 'update'])->name('tamu.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

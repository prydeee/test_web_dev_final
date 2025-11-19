<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\TitipanController;
use App\Http\Controllers\SewaController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('kendaraan', KendaraanController::class);
    
    Route::resource('titipan', TitipanController::class)->except(['edit', 'update']);
    Route::post('/titipan/{titipan}/selesaikan', [TitipanController::class, 'selesaikan'])->name('titipan.selesaikan');
    
    Route::resource('sewa', SewaController::class)->only(['index', 'create', 'store', 'destroy']);
});

require __DIR__.'/auth.php';
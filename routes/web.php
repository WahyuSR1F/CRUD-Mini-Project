<?php

use App\Http\Controllers\Asset;
use App\Http\Controllers\AssetDetail;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Transaction;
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

    Route::resource('asset', Asset::class);
    Route::get('transaction', [Transaction::class, 'index'])->name('transaction.index');
    Route::get('asset-detail', [AssetDetail::class, 'index'])->name('asset-detail.index');
    Route::get('role', [RoleController::class, 'index'])->name('role.index');
});

require __DIR__.'/auth.php';

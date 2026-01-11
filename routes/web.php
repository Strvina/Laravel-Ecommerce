<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KuceController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [KuceController::class, 'index'])->name('kuces.index');
Route::get('/kuce/{id}', [KuceController::class, 'show'])->name('kuces.show');
Route::get('/kuces', [KuceController::class, 'index'])->name('kuces.index');
Route::get('/kuces/search', [KuceController::class, 'search'])->name('kuces.search');
Route::get('/kuces/filter', [KuceController::class, 'filter'])->name('kuces.filter');

// Cart routes
Route::post('/cart/add/{kuceId}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Authenticated user profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

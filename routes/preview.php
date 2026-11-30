<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\StockMutationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController; 
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('preview')->name('preview.')->group(function () {

    // 1. Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Barang
    Route::get('/items',            [ItemController::class, 'index'])->name('items');
    Route::get('/items/create',     [ItemController::class, 'create'])->name('items.create');
    Route::post('/items',           [ItemController::class, 'store'])->name('items.store');
    Route::get('/items/{id}/edit',  [ItemController::class, 'edit'])->name('items.edit');
    Route::put('/items/{id}',       [ItemController::class, 'update'])->name('items.update');
    Route::delete('/items/{id}',    [ItemController::class, 'destroy'])->name('items.destroy');

    // 3. Peminjaman
    Route::get('/loans',            [LoanController::class, 'index'])->name('loans');
    Route::get('/loans/create',     [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans',           [LoanController::class, 'store'])->name('loans.store');
    Route::get('/loans/{id}',       [LoanController::class, 'show'])->name('loans.show');
    Route::patch('/loans/{id}/status', [LoanController::class, 'updateStatus'])->name('loans.status');
    Route::patch('/loans/{id}/return', [LoanController::class, 'returnItem'])->name('loans.return');

    // 4. Komplain
    Route::get('/complaints',        [ComplaintController::class, 'index'])->name('complaints');
    Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints',       [ComplaintController::class, 'store'])->name('complaints.store');
    Route::patch('/complaints/{id}/status', [ComplaintController::class, 'updateStatus'])->name('complaints.status');

    // 5. Mutasi Stok
    Route::get('/stock-mutations',  [StockMutationController::class, 'index'])->name('stock-mutations');
    Route::get('/stock-mutations/create', [StockMutationController::class, 'create'])->name('stock-mutations.create');
    Route::post('/stock-mutations',       [StockMutationController::class, 'store'])->name('stock-mutations.store');

    // 6. Pengguna (Users)
    Route::get('/users',            [UserController::class, 'index'])->name('users');
    Route::get('/users/create',     [UserController::class, 'create'])->name('users.create');
    Route::post('/users',           [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit',  [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}',       [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}',    [UserController::class, 'destroy'])->name('users.destroy');

    // 7. Profil Sendiri (BARU)
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile',  [ProfileController::class, 'update'])->name('profile.update');
});

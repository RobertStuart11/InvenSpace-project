<?php

use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockMutationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RestockOrderController;
use App\Http\Controllers\ItemRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('preview')->name('preview.')->group(function () {

    // 1. Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Barang (lihat: semua peran; kelola: admin & guru)
    Route::get('/items', [ItemController::class, 'index'])->name('items');
    Route::middleware('role:admin,guru')->group(function () {
        Route::get('/items/create',     [ItemController::class, 'create'])->name('items.create');
        Route::post('/items',           [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{id}/edit',  [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{id}',       [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{id}',    [ItemController::class, 'destroy'])->name('items.destroy');
    });

    // 3. Peminjaman
    //    siswa: mengajukan | guru: setujui/tolak | admin: serahkan & terima pengembalian
    Route::get('/loans', [LoanController::class, 'index'])->name('loans');
    Route::middleware('role:siswa')->group(function () {
        Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
        Route::post('/loans',       [LoanController::class, 'store'])->name('loans.store');
    });
    Route::get('/loans/{loan}', [LoanController::class, 'show'])->whereNumber('loan')->name('loans.show');
    Route::patch('/loans/{loan}/status', [LoanController::class, 'updateStatus'])
        ->whereNumber('loan')->middleware('role:guru')->name('loans.status');
    Route::patch('/loans/{loan}/handover', [LoanController::class, 'handover'])
        ->whereNumber('loan')->middleware('role:admin')->name('loans.handover');
    Route::patch('/loans/{loan}/return', [LoanController::class, 'receiveReturn'])
        ->whereNumber('loan')->middleware('role:admin')->name('loans.return');

    // 4. Komplain (siswa membuat; admin & guru menanggapi)
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints');
    Route::middleware('role:siswa')->group(function () {
        Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints',       [ComplaintController::class, 'store'])->name('complaints.store');
    });
    Route::patch('/complaints/{id}/status', [ComplaintController::class, 'updateStatus'])
        ->middleware('role:admin,guru')->name('complaints.status');

    // 5. Mutasi Stok (admin & guru)
    Route::middleware('role:admin,guru')->group(function () {
        Route::get('/stock-mutations',        [StockMutationController::class, 'index'])->name('stock-mutations');
        Route::get('/stock-mutations/create', [StockMutationController::class, 'create'])->name('stock-mutations.create');
        Route::post('/stock-mutations',       [StockMutationController::class, 'store'])->name('stock-mutations.store');
    });

    // 6. Jadwal Pengadaan / Restock (admin & guru)
    Route::middleware('role:admin,guru')->group(function () {
        Route::get('/restocks',              [RestockOrderController::class, 'index'])->name('restocks');
        Route::get('/restocks/create',       [RestockOrderController::class, 'create'])->name('restocks.create');
        Route::post('/restocks',             [RestockOrderController::class, 'store'])->name('restocks.store');
        Route::get('/restocks/{id}',         [RestockOrderController::class, 'show'])->name('restocks.show');
        Route::post('/restocks/{id}/receive',[RestockOrderController::class, 'receive'])->name('restocks.receive');
    });

    // 7. Pengguna (admin)
    Route::middleware('role:admin')->group(function () {
        Route::get('/users',            [UserController::class, 'index'])->name('users');
        Route::get('/users/create',     [UserController::class, 'create'])->name('users.create');
        Route::post('/users',           [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}/edit',  [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}',       [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}',    [UserController::class, 'destroy'])->name('users.destroy');
    });

    // 8. Profil sendiri
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        // Request Barang (Guru minta, Admin lihat)
    Route::get('/requests', [ItemRequestController::class, 'index'])->name('requests');
    Route::middleware('role:guru')->group(function () {
        Route::get('/requests/create', [ItemRequestController::class, 'create'])->name('requests.create');
        Route::post('/requests', [ItemRequestController::class, 'store'])->name('requests.store');
    });
    Route::patch('/requests/{id}/status', [ItemRequestController::class, 'updateStatus'])->middleware('role:admin')->name('requests.status');
});

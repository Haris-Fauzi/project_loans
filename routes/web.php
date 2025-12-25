<?php

use App\Http\Controllers\Admin\LaptopController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PeminjamanLaptopController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\PeminjamanController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/laptop', [LaptopController::class, 'index'])->name('admin.laptop.index');
    Route::get('/admin/laptop/create', [LaptopController::class, 'create'])->name('admin.laptop.create');
    Route::post('/admin/laptop', [LaptopController::class, 'store'])->name('admin.laptop.store');
    Route::get('/admin/laptop/{id}/edit', [LaptopController::class, 'edit'])->name('admin.laptop.edit');
    Route::put('/admin/laptop/{id}', [LaptopController::class, 'update'])->name('admin.laptop.update');
    Route::delete('/admin/laptop/{id}', [LaptopController::class, 'destroy'])->name('admin.laptop.destroy');
    Route::get('/admin/peminjaman', [PeminjamanController::class, 'index']);
    Route::post('/admin/peminjaman/{id}/approve', [PeminjamanController::class, 'approve']);
    Route::post('/admin/peminjaman/{id}/reject', [PeminjamanController::class, 'reject']);
    Route::post('/admin/peminjaman/{id}/kembali', [PeminjamanController::class, 'kembali']);


});

Route::middleware(['auth'])->group(function () {
    Route::get('/siswa', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/siswa/pinjam', [PeminjamanLaptopController::class, 'create'])->name('siswa.peminjaman.create');
    Route::post('/siswa/pinjam', [PeminjamanLaptopController::class, 'store'])->name('siswa.peminjaman.store');        
});


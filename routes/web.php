<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect(Auth::user()->role === 'admin' ? '/admin' : '/kasir');
    }

    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->middleware('auth');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'admin']);

    Route::get('/barang', [AdminController::class, 'barang']);
    Route::get('/barang/tambah', [AdminController::class, 'tambah_barang']);
    Route::post('/barang/simpan', [AdminController::class, 'simpan_barang']);
    Route::get('/barang/edit/{id}', [AdminController::class, 'edit_barang']);
    Route::post('/barang/update/{id}', [AdminController::class, 'update_barang']);
    Route::delete('/barang/delete/{id}', [AdminController::class, 'delete_barang']);

    Route::get('/laporan', [LaporanController::class, 'index']);
    Route::get('/laporan/barang', [LaporanController::class, 'cetak_barang']);
});

Route::view('/kasir', 'kasir.beranda')->middleware(['auth', 'role:kasir']);

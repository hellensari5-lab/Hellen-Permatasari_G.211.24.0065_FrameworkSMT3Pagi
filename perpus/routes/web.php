<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\infoController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\PerpusController;
use App\Http\Controllers\LoginController;


// --------------------------------------------------------
// RUTE AUTENTIKASI
// --------------------------------------------------------

// Form login
Route::get('/login', [PerpusController::class, 'login'])
    ->name('login')
    ->middleware('guest');

// Proses login
Route::post('/login', [LoginController::class, 'authenticate'])
    ->middleware('guest');

// Logout (gunakan POST agar aman)
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// --------------------------------------------------------
// REDIRECT UTAMA
// --------------------------------------------------------

Route::get('/', function () {
    return redirect('/perpus');
});


// --------------------------------------------------------
// HALAMAN PERPUS (DILINDUNGI AUTH)
// --------------------------------------------------------

Route::middleware(['auth'])->group(function () {

    // Dashboard Perpustakaan
    Route::get('/perpus', [PerpusController::class, 'index']);

    // -------- CRUD BUKU -------- //
    Route::get('/buku', [BukuController::class, 'index']);
    Route::get('/buku/add', [BukuController::class, 'add_new']);
    Route::post('/buku/save', [BukuController::class, 'save']);
    Route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
    Route::post('/buku/update/{id}', [BukuController::class, 'update']);
    Route::delete('/buku/delete/{id}', [BukuController::class, 'delete']);

    // -------- CRUD ANGGOTA -------- //
    Route::get('/anggota', [AnggotaController::class, 'index']);
    Route::get('/anggota/add', [AnggotaController::class, 'add']);
    Route::post('/anggota/save', [AnggotaController::class, 'save']);
    Route::get('/anggota/edit/{id}', [AnggotaController::class, 'edit']);
    Route::post('/anggota/update/{id}', [AnggotaController::class, 'update']);
    Route::delete('/anggota/delete/{id}', [AnggotaController::class, 'delete']);

    // -------- CRUD PINJAM -------- //
    Route::get('/pinjam', [PinjamController::class, 'index']);
    Route::get('/pinjam/add', [PinjamController::class, 'add']);
    Route::post('/pinjam/save', [PinjamController::class, 'save']);
    Route::get('/pinjam/edit/{id}', [PinjamController::class, 'edit']);
    Route::post('/pinjam/update/{id}', [PinjamController::class, 'update']);
    Route::delete('/pinjam/delete/{id}', [PinjamController::class, 'delete']);
});


// --------------------------------------------------------
// RUTE LAIN (TIDAK DILINDUNGI)
// --------------------------------------------------------

Route::get('/ftik', function () {
    return view('ftik');
});

Route::get('/info', function () {
    return view('info', ['progdi' => 'TI']);
});

Route::get('/info/{kd}', [infoController::class, 'infoMhs']);


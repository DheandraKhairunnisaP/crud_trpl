<?php
// routes/web.php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

// Resource Route mendaftarkan semua 7 rute CRUD
Route::resource('mahasiswa', MahasiswaController::class);

// Mengarahkan root URL langsung ke daftar mahasiswa
Route::get('/', function () {
    return redirect()->route('mahasiswa.index');
});
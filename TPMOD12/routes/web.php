<?php

use App\Http\Controllers\PegawaiController;
use Illuminate\Support\Facades\Route;

// Halaman utama: daftar pegawai
Route::get('/', [PegawaiController::class, 'index'])->name('pegawai.index');

// Halaman tambah pegawai (form)
Route::get('/pegawai/tambah', [PegawaiController::class, 'createView'])->name('pegawai.createView');

// Proses simpan pegawai baru ke database
Route::post('/pegawai', [PegawaiController::class, 'create'])->name('pegawai.create');

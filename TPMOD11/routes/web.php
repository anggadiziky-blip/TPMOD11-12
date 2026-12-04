<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/form');

// Halaman 1: form input nama & NIM (disimpan ke session)
Route::get('/form', [MahasiswaController::class, 'form'])->name('mahasiswa.form');
Route::post('/form', [MahasiswaController::class, 'simpan'])->name('mahasiswa.simpan');

// Halaman 2: menampilkan nama & NIM dari session
Route::get('/tampil', [MahasiswaController::class, 'tampil'])->name('mahasiswa.tampil');
Route::post('/hapus', [MahasiswaController::class, 'hapus'])->name('mahasiswa.hapus');

<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    // fungsi ini untuk menampilkan halaman utama dan mengirimkan data pegawai ke halaman tersebut
    public function index()
    {
        // query untuk mengambil semua data pegawai dari db
        $employees = Pegawai::orderBy('id')->get();

        // code untuk redirect ke halaman utama dan mengirimkan data
        return view('home', ['employees' => $employees]);
    }

    public function create(Request $request)
    {
        // validasi input dari form tambah pegawai
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'posisi' => ['required', Rule::in(Pegawai::DAFTAR_POSISI)],
            'gaji' => ['required', 'integer', 'min:1', 'max:999999999999'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama lengkap maksimal 100 karakter.',
            'posisi.required' => 'Silakan pilih posisi.',
            'posisi.in' => 'Posisi yang dipilih tidak valid.',
            'gaji.required' => 'Gaji wajib diisi.',
            'gaji.integer' => 'Gaji harus berupa angka tanpa titik atau koma.',
            'gaji.min' => 'Gaji harus lebih dari 0.',
            'gaji.max' => 'Gaji terlalu besar.',
        ]);

        // code untuk menambahkan data pegawai baru ke db
        Pegawai::create($validated);

        return redirect('/')->with('status', 'Data berhasil ditambahkan');
    }

    public function createView()
    {
        // code utk menampilkan halaman tambah pegawai
        return view('tambah', ['daftarPosisi' => Pegawai::DAFTAR_POSISI]);
    }
}

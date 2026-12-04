<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

/**
 * Controller Mahasiswa (bagian "C" pada MVC).
 *
 * Mengatur alur halaman: menampilkan form, menyimpan input ke session,
 * menampilkan data dari session, dan menghapus data session.
 */
class MahasiswaController extends Controller
{
    /** Halaman 1: form input nama dan NIM. */
    public function form(Request $request)
    {
        // Jika sudah pernah mengisi, form diisi ulang dengan data dari session.
        $mahasiswa = Mahasiswa::dariSession($request->session());

        return view('mahasiswa.form', ['mahasiswa' => $mahasiswa]);
    }

    /** Proses form: validasi lalu simpan nama dan NIM ke session. */
    public function simpan(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nim' => ['required', 'digits_between:8,15'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.digits_between' => 'NIM harus berupa angka 8 sampai 15 digit.',
        ]);

        $mahasiswa = new Mahasiswa(trim($validated['nama']), $validated['nim']);
        $mahasiswa->simpanKeSession($request->session());

        return redirect()
            ->route('mahasiswa.tampil')
            ->with('status', 'Data berhasil disimpan ke session.');
    }

    /** Halaman 2: menampilkan nama dan NIM yang berasal dari session. */
    public function tampil(Request $request)
    {
        $mahasiswa = Mahasiswa::dariSession($request->session());

        return view('mahasiswa.tampil', [
            'mahasiswa' => $mahasiswa,
            'sessionId' => $request->session()->getId(),
        ]);
    }

    /** Menghapus data mahasiswa dari session. */
    public function hapus(Request $request)
    {
        Mahasiswa::hapusDariSession($request->session());

        return redirect()
            ->route('mahasiswa.form')
            ->with('status', 'Data session berhasil dihapus.');
    }
}

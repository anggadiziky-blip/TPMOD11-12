<?php

namespace App\Models;

use Illuminate\Contracts\Session\Session;

/**
 * Model Mahasiswa (bagian "M" pada MVC).
 *
 * Data mahasiswa tidak disimpan di database, melainkan di SESSION.
 * Model ini membungkus cara menyimpan, membaca, dan menghapus data
 * tersebut sehingga controller tidak perlu tahu detail key session-nya.
 */
class Mahasiswa
{
    /** Key yang dipakai untuk menyimpan data di session. */
    public const SESSION_KEY = 'mahasiswa';

    public function __construct(
        public string $nama,
        public string $nim,
    ) {}

    /** Simpan data mahasiswa ini ke dalam session. */
    public function simpanKeSession(Session $session): void
    {
        $session->put(self::SESSION_KEY, [
            'nama' => $this->nama,
            'nim' => $this->nim,
        ]);
    }

    /** Ambil data mahasiswa dari session (null jika belum ada). */
    public static function dariSession(Session $session): ?self
    {
        $data = $session->get(self::SESSION_KEY);

        if (! is_array($data)) {
            return null;
        }

        return new self($data['nama'], $data['nim']);
    }

    /** Hapus data mahasiswa dari session. */
    public static function hapusDariSession(Session $session): void
    {
        $session->forget(self::SESSION_KEY);
    }
}

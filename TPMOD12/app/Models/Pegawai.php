<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    /** Nama tabel sesuai file migration. */
    protected $table = 'pegawais';

    /** Primary key tabel. */
    protected $primaryKey = 'id';

    /** Kolom yang boleh diisi oleh user (mass assignment). */
    protected $fillable = [
        'nama',
        'posisi',
        'gaji',
    ];

    /** Daftar posisi yang tersedia pada form tambah pegawai. */
    public const DAFTAR_POSISI = [
        'Project Manager',
        'Software Engineer',
        'UI/UX Designer',
        'Quality Assurance',
        'Data Analyst',
        'HR Staff',
    ];

    protected function casts(): array
    {
        return [
            'gaji' => 'integer',
        ];
    }
}

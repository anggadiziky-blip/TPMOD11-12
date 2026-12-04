# Tugas Pendahuluan Modul 12 – Laravel Database 1

**Pemrograman Web – Ganjil 2026/2027**

| | |
|---|---|
| **Nama** | Angga Farhat Diziky |
| **NIM** | 103092400060 |
| **Kelas** | IT 07 01 |

Aplikasi daftar karyawan **PT. Angga** dengan Laravel + MySQL: model `Pegawai` (ID, nama, posisi, gaji), migration, controller `PegawaiController`, halaman utama (daftar pegawai), dan halaman tambah pegawai.

Laporan lengkap (Word): [`Laporan_TP_Modul_12.docx`](Laporan_TP_Modul_12.docx)

---

## Langkah Pengerjaan

### 1. Membuat project Laravel baru
```
composer create-project laravel/laravel TPMOD12
```

### 2. Membuat database `list-pegawai`
XAMPP → Start **MySQL** → phpMyAdmin → buat database baru bernama **`list-pegawai`**.

### 3. Konfigurasi `.env`

Sebelum:
```
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```

Sesudah:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=list-pegawai
DB_USERNAME=root
DB_PASSWORD=
```

> Catatan: di laptop saya port 3306 sudah dipakai service MySQL 8 lain, jadi MySQL (MariaDB) XAMPP dijalankan di port **3307** dan `DB_PORT` di `.env` lokal disesuaikan menjadi `3307`. File `.env.example` tetap memakai `3306` sesuai soal.

### 4. Membuat model `Pegawai` + migration, dan controller
```
php artisan make:model Pegawai -m
php artisan make:controller PegawaiController
```
![make model dan controller](screenshots/setup-1-make-model-controller.png)

### 5. Mengisi migration `database/migrations/xxxx_create_pegawais_table.php`
```php
public function up(): void
{
    Schema::create('pegawais', function (Blueprint $table) {
        $table->id();                          // ID (auto increment, primary key)
        $table->string('nama', 100);           // nama lengkap pegawai
        $table->string('posisi', 50);          // posisi / jabatan
        $table->unsignedBigInteger('gaji');    // gaji dalam Rupiah
        $table->timestamps();                  // created_at & updated_at
    });
}
```

### 6. Menjalankan migration
```
php artisan migrate:fresh
```
![migrate fresh](screenshots/setup-2-migrate-fresh.png)

Tabel `pegawais` terbentuk di database `list-pegawai` dengan kolom `id`, `nama`, `posisi`, `gaji`, serta `created_at` dan `updated_at` (dari `$table->timestamps()`):

![struktur tabel pegawais](screenshots/setup-3-struktur-tabel-pegawais.png)

### 7. Model `app/Models/Pegawai.php`
```php
class Pegawai extends Model
{
    protected $table = 'pegawais';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama',
        'posisi',
        'gaji',
    ];
}
```
Ditambah konstanta `DAFTAR_POSISI` (pilihan posisi pada form) dan cast `gaji` ke integer.

### 8. Controller `app/Http/Controllers/PegawaiController.php`

| Fungsi | Keterangan |
|---|---|
| `index()` | `Pegawai::orderBy('id')->get()` mengambil semua data pegawai lalu `return view('home', ['employees' => $employees])`. |
| `createView()` | Menampilkan halaman `tambah` beserta daftar posisi. |
| `create()` | Validasi input (nama wajib maks. 100 karakter, posisi harus salah satu dari daftar, gaji angka > 0), `Pegawai::create($validated)`, lalu `redirect('/')->with('status', 'Data berhasil ditambahkan')`. |

### 9. Route `routes/web.php`

| Method | URL | Controller |
|---|---|---|
| GET | `/` | `PegawaiController@index` (halaman utama) |
| GET | `/pegawai/tambah` | `PegawaiController@createView` (halaman tambah) |
| POST | `/pegawai` | `PegawaiController@create` (simpan ke database) |

### 10. View (Blade + Bootstrap 5)

- `resources/views/layouts/app.blade.php`: layout dengan navbar gelap.
- `resources/views/home.blade.php`: tabel ID, Nama, Posisi (badge), Gaji (format `Rp 50.000.000`), tombol **Tambah**, pesan sukses, dan *"No data available."* bila kosong (`@forelse`).
- `resources/views/tambah.blade.php`: form Nama Lengkap, Posisi / Jabatan (select), Gaji (IDR) dengan prefix `Rp`, tombol **Batal** dan **Simpan Data**, `@csrf`, serta pesan error validasi.

---

## Cara Menjalankan

```
cd TPMOD12
composer install
copy .env.example .env
php artisan key:generate
# pastikan MySQL XAMPP aktif & database list-pegawai sudah dibuat
php artisan migrate:fresh
php artisan serve
```

Buka **http://127.0.0.1:8000**.

---

## Hasil Output

### 1. Halaman utama (belum ada data)
![Home kosong](screenshots/app-1-home-kosong.png)

### 2. Halaman tambah pegawai
![Tambah pegawai](screenshots/app-2-tambah-pegawai.png)

### 3. Validasi saat form dikirim kosong
![Validasi](screenshots/app-3-validasi.png)

### 4. Form diisi
![Form terisi](screenshots/app-4-form-terisi.png)

### 5. Data berhasil ditambahkan
![Data berhasil ditambahkan](screenshots/app-5-data-berhasil-ditambahkan.png)

### 6. Setelah menambahkan beberapa pegawai
![Daftar pegawai](screenshots/app-6-daftar-beberapa-pegawai.png)

### 7. Data tersimpan di tabel `pegawais` (database `list-pegawai`)
![Data di database](screenshots/app-7-data-tersimpan-di-database.png)

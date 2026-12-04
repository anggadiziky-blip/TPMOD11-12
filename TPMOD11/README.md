# Tugas Pendahuluan Modul 11 – Laravel

**Pemrograman Web – Ganjil 2026/2027**

| | |
|---|---|
| **Nama** | Angga Farhat Diziky |
| **NIM** | 103092400060 |
| **Kelas** | IT 07 01 |

Aplikasi Laravel sederhana dengan dua halaman berkonsep **MVC** dan **Session**: halaman form untuk menyimpan nama dan NIM ke session, dan halaman tampilan yang membaca kembali data tersebut dari session.

Laporan lengkap (Word): [`Laporan_TP_Modul_11.docx`](Laporan_TP_Modul_11.docx)

---

## A. Essay

### 1. Apa itu framework Laravel?

**Laravel** adalah framework aplikasi web *open source* berbasis **PHP** yang dibuat oleh Taylor Otwell pada tahun 2011. Laravel menerapkan pola arsitektur **MVC (Model–View–Controller)** dan menyediakan banyak fitur siap pakai sehingga pengembang tidak perlu menulis ulang hal-hal dasar dari nol, misalnya:

- **Routing** yang ringkas untuk memetakan URL ke logika aplikasi.
- **Blade**, *template engine* untuk membuat tampilan.
- **Eloquent ORM** untuk mengakses database memakai objek PHP, bukan query SQL mentah.
- **Migration & Seeder** untuk mengelola struktur dan isi database lewat kode.
- **Artisan**, *command line* untuk membuat controller, model, migration, menjalankan server, dan lainnya.
- Fitur keamanan bawaan: proteksi **CSRF**, *hashing* password, validasi input, dan *escaping* output untuk mencegah XSS.
- **Session, cache, queue, mail, authentication**, dan lain-lain.

Laravel dipasang dan dikelola dependensinya menggunakan **Composer**. Tujuannya membuat pengembangan web lebih cepat, terstruktur, aman, dan mudah dirawat.

### 2. Istilah yang sering ditemui pada framework Laravel

| Istilah | Penjelasan |
|---|---|
| **MVC** | Pola arsitektur yang memisahkan aplikasi menjadi **Model** (data & logika data), **View** (tampilan), dan **Controller** (penghubung yang menerima request, memproses, lalu memilih view). |
| **Model** | Class yang mewakili data, biasanya satu tabel database (lewat Eloquent). Disimpan di `app/Models`. |
| **View** | File tampilan yang dikirim ke browser. Di Laravel memakai Blade (`*.blade.php`) di `resources/views`. |
| **Controller** | Class yang berisi method untuk menangani request. Disimpan di `app/Http/Controllers`. |
| **Route** | Aturan yang memetakan URL + method HTTP (GET, POST, dll.) ke controller atau closure. Didefinisikan di `routes/web.php`. |
| **Blade** | *Template engine* Laravel. Mendukung `{{ }}` untuk menampilkan data (otomatis di-*escape*), `@if`, `@foreach`, `@extends`, `@section`, `@yield`, dan lain-lain. |
| **Artisan** | CLI bawaan Laravel, contoh `php artisan serve`, `php artisan make:controller`, `php artisan migrate`. |
| **Composer** | *Dependency manager* PHP untuk memasang Laravel beserta library-nya. |
| **Eloquent ORM** | *Object Relational Mapper* yang membuat setiap tabel diwakili sebuah model, contoh `Pegawai::all()`. |
| **Migration** | File PHP yang berisi skema tabel database, seperti *version control* untuk database. |
| **Seeder & Factory** | Untuk mengisi database dengan data awal atau data dummy. |
| **Middleware** | Lapisan penyaring request sebelum sampai ke controller, contoh `auth` dan pengecekan CSRF. |
| **Request & Response** | Objek yang mewakili data masuk dari pengguna (`Request`) dan data yang dikirim kembali (`Response`, `view()`, `redirect()`). |
| **Validation** | Fitur validasi input, contoh `$request->validate(['nama' => 'required'])`. |
| **CSRF Token** | Token keamanan pada form (`@csrf`) untuk mencegah serangan *Cross-Site Request Forgery*. |
| **Session** | Penyimpanan data sementara milik seorang pengguna yang bertahan antar-request. |
| **Flash Data** | Data session yang hanya berlaku untuk satu request berikutnya, contoh pesan sukses `->with('status', '...')`. |
| **`.env`** | File konfigurasi environment (nama aplikasi, koneksi database, driver session, dll.). |
| **Service Container & Service Provider** | Mekanisme Laravel untuk mengatur *dependency injection* dan mendaftarkan layanan aplikasi. |
| **Facade** | Antarmuka statis ke layanan di service container, contoh `Route::get()`, `Session::put()`, `DB::table()`. |
| **Helper** | Fungsi global bantuan seperti `route()`, `view()`, `redirect()`, `session()`, `old()`. |

### 3. Apa itu session pada Laravel dan cara kerjanya?

**Session** adalah mekanisme untuk menyimpan data milik seorang pengguna di sisi **server** agar data tersebut tetap ada di antara beberapa request. Protokol HTTP bersifat *stateless* (setiap request berdiri sendiri), sehingga session dipakai untuk "mengingat" pengguna, misalnya status login, isi keranjang belanja, atau pesan notifikasi.

**Cara kerja session di Laravel:**

1. Saat pengguna pertama kali mengakses aplikasi, middleware `StartSession` membuat **Session ID** acak yang unik.
2. Session ID dikirim ke browser dalam bentuk **cookie** (nama default `laravel-session`, isinya dienkripsi).
3. Data session disimpan di server sesuai **driver** pada `.env` (`SESSION_DRIVER`): `file` (`storage/framework/sessions`), `database` (tabel `sessions`), `cookie`, `redis`, `memcached`, atau `array`. Pada project ini dipakai driver **`database`** (default Laravel terbaru).
4. Pada request berikutnya, browser otomatis mengirim cookie tersebut. Laravel membaca Session ID, lalu memuat data session yang sesuai dari penyimpanan.
5. Data session dapat dibaca/diubah di controller dan view.
6. Di akhir request, Laravel menyimpan kembali perubahan data session. Session kedaluwarsa setelah `SESSION_LIFETIME` menit (default 120) tidak aktif.

**Cara menggunakan session:**

```php
// Menyimpan data
$request->session()->put('mahasiswa', ['nama' => 'Angga', 'nim' => '103092400060']);
session(['key' => 'value']);

// Membaca data (dengan nilai default)
$data = $request->session()->get('mahasiswa');
$data = session('mahasiswa', null);

// Mengecek & menghapus
$request->session()->has('mahasiswa');
$request->session()->forget('mahasiswa');   // hapus satu key
$request->session()->flush();               // hapus semua

// Flash data: hanya untuk satu request berikutnya
return redirect('/tampil')->with('status', 'Data berhasil disimpan!');
```

```
Browser ──(request + cookie laravel-session)──► Laravel (StartSession)
                                                    │ baca Session ID
                                                    ▼
                                    Penyimpanan session (database/file)
                                                    │ data milik pengguna
                                                    ▼
Browser ◄──(response + cookie diperbarui)──── Controller / View
```

---

## B. Pembuatan Project Laravel (Soal No. 4)

Kebutuhan: **PHP 8.3+** (dipakai PHP 8.4 dari XAMPP) dan **Composer**.

### Tahap 1 – Cek versi PHP dan Composer
```
php -v
composer -V
```
![Cek PHP dan Composer](screenshots/setup-1-cek-php-composer.png)

### Tahap 2 – Membuat project Laravel baru
```
composer create-project laravel/laravel TPMOD11
```
![Create project](screenshots/setup-2-create-project.png)

### Tahap 3 – Instalasi selesai
Composer otomatis membuat file `.env`, meng-*generate* `APP_KEY`, membuat database SQLite, dan menjalankan migration bawaan (termasuk tabel `sessions`).

![Create project selesai](screenshots/setup-3-create-project-selesai.png)

### Tahap 4 – Masuk ke folder project dan cek versi Laravel
```
cd TPMOD11
php artisan --version
```
![Struktur project](screenshots/setup-4-struktur-project.png)

### Tahap 5 – Menjalankan development server
```
php artisan serve --port=8011
```
![Artisan serve](screenshots/setup-5-artisan-serve.png)

### Tahap 6 – Halaman bawaan Laravel berhasil tampil di browser
![Halaman welcome Laravel](screenshots/setup-6-halaman-welcome.png)

---

## C. Kode Program (Soal No. 5)

### Struktur file yang dibuat/diubah

```
TPMOD11/
├── app/
│   ├── Models/
│   │   └── Mahasiswa.php              ← Model  (M)
│   └── Http/Controllers/
│       └── MahasiswaController.php    ← Controller (C)
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php              ← layout utama (navbar, alert, CSS)
│   └── mahasiswa/
│       ├── form.blade.php             ← View halaman 1 (form input)
│       └── tampil.blade.php           ← View halaman 2 (tampil data)
└── routes/
    └── web.php                        ← daftar route
```

### Alur MVC + Session

```
[Halaman Form]  --POST /form-->  Route  -->  MahasiswaController@simpan
                                                 │ validasi input
                                                 │ new Mahasiswa(nama, nim)
                                                 │ ->simpanKeSession()   ──► SESSION
                                                 ▼
                                         redirect ke /tampil
[Halaman Tampil] <-- view --  MahasiswaController@tampil  ◄── Mahasiswa::dariSession()
```

### `routes/web.php`

| Method | URL | Controller | Fungsi |
|---|---|---|---|
| GET | `/` | – | redirect ke `/form` |
| GET | `/form` | `MahasiswaController@form` | menampilkan halaman form |
| POST | `/form` | `MahasiswaController@simpan` | validasi & simpan nama + NIM ke session |
| GET | `/tampil` | `MahasiswaController@tampil` | menampilkan data dari session |
| POST | `/hapus` | `MahasiswaController@hapus` | menghapus data dari session |

### Model – `app/Models/Mahasiswa.php`

Data pada tugas ini disimpan di **session**, bukan di database, jadi model ini adalah class PHP biasa (bukan Eloquent). Model membungkus semua urusan data:

- `simpanKeSession()` → `$session->put('mahasiswa', ['nama' => ..., 'nim' => ...])`
- `dariSession()` → `$session->get('mahasiswa')` lalu dibuat kembali menjadi objek `Mahasiswa` (atau `null` jika belum ada)
- `hapusDariSession()` → `$session->forget('mahasiswa')`

Dengan begitu controller tidak perlu tahu nama key session yang dipakai.

### Controller – `app/Http/Controllers/MahasiswaController.php`

- `form()` menampilkan view `mahasiswa.form`. Jika session sudah berisi data, form diisi ulang dengan data tersebut.
- `simpan()` memvalidasi input (`nama` wajib, maks. 100 karakter; `nim` wajib, angka 8–15 digit), menyimpan ke session melalui model, lalu `redirect()->route('mahasiswa.tampil')->with('status', ...)` (pesan sukses memakai **flash session**).
- `tampil()` membaca data dari session melalui model lalu mengirimkannya ke view `mahasiswa.tampil` (juga menampilkan Session ID sebagai bukti data berasal dari session).
- `hapus()` menghapus data session lalu kembali ke form.

### View – Blade

- `layouts/app.blade.php`: kerangka HTML, navbar, CSS, dan pesan flash `session('status')`.
- `mahasiswa/form.blade.php`: form `POST` dengan `@csrf`, input `nama` & `nim`, pesan error `@error`, nilai lama `old()`.
- `mahasiswa/tampil.blade.php`: menampilkan `{{ $mahasiswa->nama }}` dan `{{ $mahasiswa->nim }}`; jika session kosong tampil pesan *"Belum ada data di session"*.

---

## Cara Menjalankan

```
cd TPMOD11
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate        # membuat tabel sessions (SQLite)
php artisan serve
```

Buka **http://127.0.0.1:8000** di browser.

---

## Hasil Output

### 1. Halaman tampil sebelum ada data di session
![Tampil kosong](screenshots/app-1-tampil-kosong.png)

### 2. Halaman form input
![Form kosong](screenshots/app-2-form-kosong.png)

### 3. Validasi: nama kosong dan NIM bukan angka
![Validasi](screenshots/app-3-validasi.png)

### 4. Form diisi nama dan NIM
![Form terisi](screenshots/app-4-form-terisi.png)

### 5. Setelah submit: data ditampilkan dari session
![Tampil dari session](screenshots/app-5-tampil-dari-session.png)

### 6. Kembali ke form: input otomatis terisi dari session
![Form terisi ulang](screenshots/app-6-form-terisi-ulang-dari-session.png)

### 7. Session dihapus
![Session dihapus](screenshots/app-7-session-dihapus.png)

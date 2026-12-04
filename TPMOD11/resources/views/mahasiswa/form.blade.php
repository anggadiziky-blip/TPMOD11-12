@extends('layouts.app')

@section('title', 'Form Input')

@section('content')
<div class="card">
    <div class="card-head">
        <h1>Form Input Mahasiswa</h1>
        <p>Nama dan NIM yang dikirim akan disimpan ke dalam session Laravel.</p>
    </div>
    <div class="card-body">
        <form action="{{ route('mahasiswa.simpan') }}" method="POST" novalidate>
            @csrf

            <div class="field">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" placeholder="Contoh: Budi Santoso"
                       value="{{ old('nama', $mahasiswa?->nama) }}"
                       class="{{ $errors->has('nama') ? 'invalid' : '' }}">
                @error('nama')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" inputmode="numeric" placeholder="Contoh: 1030924000xx"
                       value="{{ old('nim', $mahasiswa?->nim) }}"
                       class="{{ $errors->has('nim') ? 'invalid' : '' }}">
                @error('nim')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <a href="{{ route('mahasiswa.tampil') }}" class="btn btn-light">Lihat Data</a>
                <button type="submit" class="btn btn-primary">Simpan ke Session</button>
            </div>
        </form>
    </div>
</div>
@endsection

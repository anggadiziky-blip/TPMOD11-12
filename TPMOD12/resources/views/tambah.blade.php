@extends('layouts.app')

@section('title', 'Tambah Karyawan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0">Tambah Karyawan Baru</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('pegawai.create') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Ex: Angga Farhat Diziky">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="posisi" class="form-label">Posisi / Jabatan</label>
                            <select id="posisi" name="posisi" class="form-select @error('posisi') is-invalid @enderror">
                                <option value="" disabled @selected(! old('posisi'))>Pilih Posisi</option>
                                @foreach ($daftarPosisi as $posisi)
                                    <option value="{{ $posisi }}" @selected(old('posisi') === $posisi)>{{ $posisi }}</option>
                                @endforeach
                            </select>
                            @error('posisi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gaji" class="form-label">Gaji (IDR)</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text">Rp</span>
                                <input type="number" id="gaji" name="gaji" value="{{ old('gaji') }}" min="1"
                                       class="form-control @error('gaji') is-invalid @enderror"
                                       placeholder="Ex: 5000000">
                                @error('gaji')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Masukkan angka saja tanpa titik atau koma.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

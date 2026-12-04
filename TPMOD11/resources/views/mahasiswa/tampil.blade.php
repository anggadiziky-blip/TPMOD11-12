@extends('layouts.app')

@section('title', 'Tampil Data')

@section('content')
<div class="card">
    <div class="card-head">
        <h1>Data Mahasiswa</h1>
        <p>Data di bawah ini dibaca dari session, bukan dari database.</p>
    </div>
    <div class="card-body">
        @if ($mahasiswa)
            <table class="data">
                <tr>
                    <th>Nama</th>
                    <td>{{ $mahasiswa->nama }}</td>
                </tr>
                <tr>
                    <th>NIM</th>
                    <td>{{ $mahasiswa->nim }}</td>
                </tr>
            </table>

            <div class="actions">
                <form action="{{ route('mahasiswa.hapus') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-light">Hapus Session</button>
                </form>
                <a href="{{ route('mahasiswa.form') }}" class="btn btn-primary">Ubah Data</a>
            </div>
        @else
            <p class="empty">Belum ada data di session. Silakan isi form terlebih dahulu.</p>
            <div class="actions">
                <a href="{{ route('mahasiswa.form') }}" class="btn btn-primary">Isi Form</a>
            </div>
        @endif

        <div class="meta">Session ID: {{ $sessionId }}</div>
    </div>
</div>
@endsection

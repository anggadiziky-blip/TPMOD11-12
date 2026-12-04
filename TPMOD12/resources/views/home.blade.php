@extends('layouts.app')

@section('title', 'Daftar Karyawan')

@section('content')
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0">Daftar Karyawan</h4>
            <a href="{{ route('pegawai.createView') }}" class="btn btn-primary">Tambah</a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 15%">ID</th>
                        <th style="width: 30%">Nama</th>
                        <th style="width: 30%">Posisi</th>
                        <th style="width: 25%">Gaji</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>{{ $employee->id }}</td>
                            <td class="fw-bold">{{ $employee->nama }}</td>
                            <td><span class="badge text-bg-info">{{ $employee->posisi }}</span></td>
                            <td>Rp {{ number_format($employee->gaji, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No data available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

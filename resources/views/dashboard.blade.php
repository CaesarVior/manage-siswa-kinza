@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data siswa yang terdaftar di sistem')

@section('topbar-actions')
    <a href="{{ route('siswa.create') }}" class="btn btn-primary">
        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        <span class="btn-label-hide-sm">Tambah Siswa</span>
    </a>
@endsection

@section('content')
    <section class="surface">
        <div class="surface-header">
            <div>
                <h2 class="surface-title">Siswa Terbaru</h2>
                <p class="surface-subtitle">5 data siswa yang terakhir ditambahkan ke database</p>
            </div>
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm">Lihat Semua Siswa</a>
        </div>

        @if ($siswaTerbaru->isEmpty())
            <div class="empty-state">
                <p class="empty-state-title">Belum ada data siswa</p>
                <p class="empty-state-desc">Mulai tambahkan data siswa pertama Anda untuk mengelolanya di sini.</p>
                <div class="empty-state-action">
                    <a href="{{ route('siswa.create') }}" class="btn btn-primary">Tambah Siswa Pertama</a>
                </div>
            </div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Kontak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswaTerbaru as $siswa)
                            <tr>
                                <td><span class="nis-code tabular">{{ $siswa->nis }}</span></td>
                                <td>
                                    <div class="cell-primary">{{ $siswa->nama_lengkap }}</div>
                                    <div class="cell-secondary">{{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir->format('d/m/Y') }}</div>
                                </td>
                                <td>
                                    <span class="badge {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'badge-male' : 'badge-female' }}">
                                        {{ $siswa->jenis_kelamin }}
                                    </span>
                                </td>
                                <td>
                                    <div class="tabular">{{ $siswa->nomor_telepon }}</div>
                                    <div class="cell-secondary">{{ $siswa->email }}</div>
                                </td>
                                <td>
                                    <a href="{{ route('siswa.show', $siswa) }}" class="btn btn-secondary btn-sm">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

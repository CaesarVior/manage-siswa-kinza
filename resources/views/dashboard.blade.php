@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data siswa yang terdaftar di sistem')

@section('topbar-actions')
    <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
@endsection

@section('content')
    <section class="surface">
        <div class="surface-header">
            <div>
                <h2 class="surface-title">Siswa Terbaru</h2>
                <p class="surface-subtitle">5 data siswa terakhir yang ditambahkan</p>
            </div>
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>

        @if ($siswaTerbaru->isEmpty())
            <div class="empty-state">
                <p class="empty-state-title">Belum ada data siswa</p>
                <p class="empty-state-desc">Tambahkan data siswa pertama untuk mulai mengelola data.</p>
                <a href="{{ route('siswa.create') }}" class="btn btn-primary">Tambah Siswa</a>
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
                                <td><span class="nis-code">{{ $siswa->nis }}</span></td>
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
                                    <div>{{ $siswa->nomor_telepon }}</div>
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

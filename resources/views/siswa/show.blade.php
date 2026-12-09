@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('page-title', 'Detail Informasi Siswa')

@section('topbar-actions')
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
    <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-primary">Ubah Data</a>
@endsection

@section('content')
    <section class="surface detail-container">
        <div class="surface-header">
            <div>
                <h2 class="profile-name">{{ $siswa->nama_lengkap }}</h2>
                <div class="profile-meta">
                    <span class="nis-code">NIS: {{ $siswa->nis }}</span>
                    <span class="badge {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'badge-male' : 'badge-female' }}">
                        {{ $siswa->jenis_kelamin }}
                    </span>
                </div>
            </div>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Nomor Induk Siswa (NIS)</span>
                <span class="detail-value">{{ $siswa->nis }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Nama Lengkap</span>
                <span class="detail-value">{{ $siswa->nama_lengkap }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Jenis Kelamin</span>
                <span class="detail-value">{{ $siswa->jenis_kelamin }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tempat Lahir</span>
                <span class="detail-value">{{ $siswa->tempat_lahir }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tanggal Lahir</span>
                <span class="detail-value">{{ $siswa->tanggal_lahir->format('d/m/Y') }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Nomor Telepon</span>
                <span class="detail-value">{{ $siswa->nomor_telepon }}</span>
            </div>

            <div class="detail-item detail-item-full">
                <span class="detail-label">Alamat Email</span>
                <span class="detail-value">{{ $siswa->email }}</span>
            </div>

            <div class="detail-item detail-item-full">
                <span class="detail-label">Alamat Lengkap</span>
                <span class="detail-value">{{ $siswa->alamat }}</span>
            </div>
        </div>

        <div class="detail-footer">
            <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-secondary btn-sm">Ubah Data</a>
            <form action="{{ route('siswa.destroy', $siswa) }}" method="POST" class="inline-form" onsubmit="return confirm('Hapus data siswa ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus Siswa</button>
            </form>
        </div>
    </section>
@endsection

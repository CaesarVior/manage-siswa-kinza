@extends('layouts.app')

@section('title', 'Tambah Data Siswa')
@section('page-title', 'Tambah Data Siswa')
@section('page-subtitle', 'Lengkapi formulir di bawah ini untuk menambahkan siswa baru')

@section('topbar-actions')
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
@endsection

@section('content')
    <section class="surface form-container">
        <div class="surface-header">
            <div>
                <h2 class="surface-title">Formulir Pendaftaran Siswa</h2>
                <p class="surface-subtitle">Kolom bertanda bintang (*) wajib diisi dengan benar</p>
            </div>
        </div>

        <form action="{{ route('siswa.store') }}" method="POST" class="surface-body" novalidate>
            @csrf

            @include('siswa._form')

            <div class="form-actions">
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Data Siswa</button>
            </div>
        </form>
    </section>
@endsection

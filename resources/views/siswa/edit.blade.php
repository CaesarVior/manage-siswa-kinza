@extends('layouts.app')

@section('title', 'Ubah Data Siswa')
@section('page-title', 'Ubah Data Siswa')
@section('page-subtitle', 'Perbarui informasi siswa ' . $siswa->nama_lengkap)

@section('topbar-actions')
    <a href="{{ route('siswa.show', $siswa) }}" class="btn btn-secondary">Kembali ke Detail</a>
@endsection

@section('content')
    <section class="surface form-container">
        <div class="surface-header">
            <div>
                <h2 class="surface-title">Formulir Pembaruan Siswa</h2>
                <p class="surface-subtitle">NIS: {{ $siswa->nis }}</p>
            </div>
        </div>

        <form action="{{ route('siswa.update', $siswa) }}" method="POST" class="surface-body" novalidate>
            @csrf
            @method('PUT')

            @include('siswa._form', ['siswa' => $siswa])

            <div class="form-actions">
                <a href="{{ route('siswa.show', $siswa) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </section>
@endsection

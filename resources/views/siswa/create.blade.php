@extends('layouts.app')

@section('title', 'Tambah Data Siswa')
@section('page-title', 'Tambah Data Siswa')

@section('topbar-actions')
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
@endsection

@section('content')
    <section class="surface form-container">
        <div class="surface-header">
            <h2 class="surface-title">Formulir Tambah Siswa</h2>
        </div>

        <form action="{{ route('siswa.store') }}" method="POST" class="surface-body" novalidate>
            @csrf
            @include('siswa._form')

            <div class="form-actions">
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </section>
@endsection

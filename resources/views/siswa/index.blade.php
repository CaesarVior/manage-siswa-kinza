@extends('layouts.app')

@section('title', 'Daftar Data Siswa')
@section('page-title', 'Data Siswa')
@section('page-subtitle', 'Kelola, cari, dan saring seluruh informasi siswa')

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
        <div class="toolbar">
            <form action="{{ route('siswa.index') }}" method="GET" class="filter-form">
                <div class="search-field">
                    <svg class="search-field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="text"
                        name="q"
                        value="{{ $keyword }}"
                        class="search-input"
                        placeholder="Cari NIS, nama, email, telepon, atau kota..."
                        aria-label="Cari siswa"
                    >
                </div>

                <select name="jenis_kelamin" class="filter-select" aria-label="Saring jenis kelamin">
                    <option value="">Semua Jenis Kelamin</option>
                    <option value="Laki-laki" @selected($jenisKelamin === 'Laki-laki')>Laki-laki</option>
                    <option value="Perempuan" @selected($jenisKelamin === 'Perempuan')>Perempuan</option>
                </select>

                <button type="submit" class="btn btn-primary">Cari</button>

                @if ($keyword !== '' || $jenisKelamin !== '')
                    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </form>
        </div>

        @if ($siswas->isEmpty())
            <div class="empty-state">
                @if ($keyword !== '' || $jenisKelamin !== '')
                    <p class="empty-state-title">Data siswa tidak ditemukan</p>
                    <p class="empty-state-desc">Tidak ada siswa yang cocok dengan kata kunci atau filter yang dipilih.</p>
                    <div class="empty-state-action">
                        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Tampilkan Semua Siswa</a>
                    </div>
                @else
                    <p class="empty-state-title">Belum ada data siswa</p>
                    <p class="empty-state-desc">Daftar siswa masih kosong. Tambahkan data siswa baru untuk memulai.</p>
                    <div class="empty-state-action">
                        <a href="{{ route('siswa.create') }}" class="btn btn-primary">Tambah Siswa</a>
                    </div>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Tempat, Tgl Lahir</th>
                            <th>Telepon &amp; Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswas as $siswa)
                            <tr>
                                <td><span class="nis-code tabular">{{ $siswa->nis }}</span></td>
                                <td class="cell-primary">{{ $siswa->nama_lengkap }}</td>
                                <td>
                                    <span class="badge {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'badge-male' : 'badge-female' }}">
                                        {{ $siswa->jenis_kelamin }}
                                    </span>
                                </td>
                                <td>
                                    <div>{{ $siswa->tempat_lahir }}</div>
                                    <div class="cell-secondary tabular">{{ $siswa->tanggal_lahir->format('d/m/Y') }}</div>
                                </td>
                                <td>
                                    <div class="tabular">{{ $siswa->nomor_telepon }}</div>
                                    <div class="cell-secondary">{{ $siswa->email }}</div>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('siswa.show', $siswa) }}" class="btn btn-secondary btn-sm">Detail</a>
                                        <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                        <form
                                            action="{{ route('siswa.destroy', $siswa) }}"
                                            method="POST"
                                            class="inline-form"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa {{ addslashes($siswa->nama_lengkap) }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('components.pagination', ['paginator' => $siswas])
        @endif
    </section>
@endsection

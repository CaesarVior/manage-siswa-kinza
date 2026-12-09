@extends('layouts.app')

@section('title', 'Daftar Data Siswa')
@section('page-title', 'Data Siswa')
@section('page-subtitle', 'Kelola, cari, dan saring data siswa')

@section('topbar-actions')
    <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
@endsection

@section('content')
    <section class="surface">
        <div class="toolbar">
            <form action="{{ route('siswa.index') }}" method="GET" class="filter-form">
                <input
                    type="text"
                    name="q"
                    value="{{ $keyword }}"
                    class="search-input"
                    placeholder="Cari NIS, nama, email, telepon, atau kota..."
                >

                <select name="jenis_kelamin" class="filter-select">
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
                <p class="empty-state-title">Data siswa tidak ditemukan</p>
                <p class="empty-state-desc">Belum ada data atau tidak cocok dengan pencarian Anda.</p>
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
                            <th>Tempat, Tgl Lahir</th>
                            <th>Telepon &amp; Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswas as $siswa)
                            <tr>
                                <td><span class="nis-code">{{ $siswa->nis }}</span></td>
                                <td class="cell-primary">{{ $siswa->nama_lengkap }}</td>
                                <td>
                                    <span class="badge {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'badge-male' : 'badge-female' }}">
                                        {{ $siswa->jenis_kelamin }}
                                    </span>
                                </td>
                                <td>
                                    <div>{{ $siswa->tempat_lahir }}</div>
                                    <div class="cell-secondary">{{ $siswa->tanggal_lahir->format('d/m/Y') }}</div>
                                </td>
                                <td>
                                    <div>{{ $siswa->nomor_telepon }}</div>
                                    <div class="cell-secondary">{{ $siswa->email }}</div>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('siswa.show', $siswa) }}" class="btn btn-secondary btn-sm">Detail</a>
                                        <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                        <form action="{{ route('siswa.destroy', $siswa) }}" method="POST" class="inline-form" onsubmit="return confirm('Hapus data siswa ini?')">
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

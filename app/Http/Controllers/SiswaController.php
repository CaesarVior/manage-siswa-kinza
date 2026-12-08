<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiswaController extends Controller
{
    /**
     * Menampilkan halaman utama (dashboard) ringkasan data siswa.
     */
    public function dashboard(): View
    {
        $siswaTerbaru = Siswa::latest()->limit(5)->get();

        return view('dashboard', [
            'siswaTerbaru' => $siswaTerbaru,
        ]);
    }

    /**
     * Menampilkan daftar data siswa beserta pencarian dan penyaringan.
     */
    public function index(Request $request): View
    {
        $keyword = $request->string('q')->toString();
        $jenisKelamin = $request->string('jenis_kelamin')->toString();

        $siswas = Siswa::query()
            ->search($keyword)
            ->jenisKelamin($jenisKelamin)
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.index', [
            'siswas' => $siswas,
            'keyword' => $keyword,
            'jenisKelamin' => $jenisKelamin,
        ]);
    }

    /**
     * Menampilkan form tambah data siswa.
     */
    public function create(): View
    {
        return view('siswa.create');
    }

    /**
     * Menyimpan data siswa baru ke database.
     */
    public function store(StoreSiswaRequest $request): RedirectResponse
    {
        $siswa = Siswa::create($request->validated());

        return redirect()
            ->route('siswa.index')
            ->with('success', "Data siswa {$siswa->nama_lengkap} (NIS: {$siswa->nis}) berhasil ditambahkan.");
    }

    /**
     * Menampilkan detail informasi satu siswa.
     */
    public function show(Siswa $siswa): View
    {
        return view('siswa.show', [
            'siswa' => $siswa,
        ]);
    }

    /**
     * Menampilkan form ubah data siswa.
     */
    public function edit(Siswa $siswa): View
    {
        return view('siswa.edit', [
            'siswa' => $siswa,
        ]);
    }

    /**
     * Memperbarui data siswa di database.
     */
    public function update(UpdateSiswaRequest $request, Siswa $siswa): RedirectResponse
    {
        $siswa->update($request->validated());

        return redirect()
            ->route('siswa.show', $siswa)
            ->with('success', "Data siswa {$siswa->nama_lengkap} berhasil diperbarui.");
    }

    /**
     * Menghapus data siswa dari database.
     */
    public function destroy(Siswa $siswa): RedirectResponse
    {
        $nama = $siswa->nama_lengkap;
        $siswa->delete();

        return redirect()
            ->route('siswa.index')
            ->with('success', "Data siswa {$nama} berhasil dihapus.");
    }
}

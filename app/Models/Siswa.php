<?php

namespace App\Models;

use Database\Factories\SiswaFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    /** @use HasFactory<SiswaFactory> */
    use HasFactory;

    protected $table = 'siswas';

    protected $primaryKey = 'nis';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nis',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'nomor_telepon',
        'email',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    /**
     * Scope pencarian siswa berdasarkan NIS, nama, tempat lahir, telepon, atau email.
     *
     * @param  Builder<Siswa>  $query
     * @return Builder<Siswa>
     */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if ($keyword === null || trim($keyword) === '') {
            return $query;
        }

        $term = '%'.trim($keyword).'%';

        return $query->where(function (Builder $subQuery) use ($term): void {
            $subQuery->where('nis', 'like', $term)
                ->orWhere('nama_lengkap', 'like', $term)
                ->orWhere('tempat_lahir', 'like', $term)
                ->orWhere('nomor_telepon', 'like', $term)
                ->orWhere('email', 'like', $term);
        });
    }

    /**
     * Scope penyaringan berdasarkan jenis kelamin.
     *
     * @param  Builder<Siswa>  $query
     * @return Builder<Siswa>
     */
    public function scopeJenisKelamin(Builder $query, ?string $jenisKelamin): Builder
    {
        if ($jenisKelamin === null || ! in_array($jenisKelamin, ['Laki-laki', 'Perempuan'], true)) {
            return $query;
        }

        return $query->where('jenis_kelamin', $jenisKelamin);
    }
}

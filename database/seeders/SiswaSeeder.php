<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $samples = [
            [
                'nis' => '2026010001',
                'nama_lengkap' => 'Ahmad Fauzan Pratama',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-04-12',
                'alamat' => 'Jl. Merdeka No. 45, Kec. Sumur Bandung, Kota Bandung',
                'nomor_telepon' => '081234567801',
                'email' => 'ahmad.fauzan@siswa.sch.id',
            ],
            [
                'nis' => '2026010002',
                'nama_lengkap' => 'Siti Aisyah Rahmawati',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '2009-08-23',
                'alamat' => 'Jl. Diponegoro No. 18, Kec. Tegalsari, Kota Surabaya',
                'nomor_telepon' => '081234567802',
                'email' => 'siti.aisyah@siswa.sch.id',
            ],
            [
                'nis' => '2026010003',
                'nama_lengkap' => 'Budi Santoso Wijaya',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '2008-11-05',
                'alamat' => 'Jl. Malioboro No. 102, Kec. Danurejan, Kota Yogyakarta',
                'nomor_telepon' => '081234567803',
                'email' => 'budi.santoso@siswa.sch.id',
            ],
            [
                'nis' => '2026010004',
                'nama_lengkap' => 'Nadia Putri Kusuma',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Semarang',
                'tanggal_lahir' => '2009-02-19',
                'alamat' => 'Jl. Pemuda No. 74, Kec. Semarang Tengah, Kota Semarang',
                'nomor_telepon' => '081234567804',
                'email' => 'nadia.putri@siswa.sch.id',
            ],
            [
                'nis' => '2026010005',
                'nama_lengkap' => 'Reza Mahendra Saputra',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2008-06-30',
                'alamat' => 'Jl. Sudirman Kav. 21, Kec. Setiabudi, Jakarta Selatan',
                'nomor_telepon' => '081234567805',
                'email' => 'reza.mahendra@siswa.sch.id',
            ],
            [
                'nis' => '2026010006',
                'nama_lengkap' => 'Dewi Lestari Anggraini',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Malang',
                'tanggal_lahir' => '2009-10-14',
                'alamat' => 'Jl. Ijen No. 9, Kec. Klojen, Kota Malang',
                'nomor_telepon' => '081234567806',
                'email' => 'dewi.lestari@siswa.sch.id',
            ],
        ];

        foreach ($samples as $data) {
            Siswa::updateOrCreate(['nis' => $data['nis']], $data);
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_recent_students_and_sidebar(): void
    {
        $siswa = Siswa::factory()->create(['nama_lengkap' => 'Ahmad Dashboard']);

        $response = $this->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Manajemen Siswa')
            ->assertSee('Siswa Terbaru')
            ->assertSee($siswa->nama_lengkap)
            ->assertSee('Data Siswa')
            ->assertSee('Tambah Siswa')
            ->assertDontSee('Total Siswa');
    }

    public function test_index_lists_searches_and_filters_students(): void
    {
        $ahmad = Siswa::factory()->create([
            'nis' => '2026000001',
            'nama_lengkap' => 'Ahmad Fauzan',
            'jenis_kelamin' => 'Laki-laki',
        ]);

        $siti = Siswa::factory()->create([
            'nis' => '2026000002',
            'nama_lengkap' => 'Siti Aisyah',
            'jenis_kelamin' => 'Perempuan',
        ]);

        $this->get(route('siswa.index'))
            ->assertOk()
            ->assertSee($ahmad->nama_lengkap)
            ->assertSee($siti->nama_lengkap);

        $this->get(route('siswa.index', ['q' => '2026000001']))
            ->assertOk()
            ->assertSee($ahmad->nama_lengkap)
            ->assertDontSee($siti->nama_lengkap);

        $this->get(route('siswa.index', ['jenis_kelamin' => 'Perempuan']))
            ->assertOk()
            ->assertSee($siti->nama_lengkap)
            ->assertDontSee($ahmad->nama_lengkap);
    }

    public function test_store_creates_new_student_with_nis_as_primary_key(): void
    {
        $payload = [
            'nis' => '0020261234',
            'nama_lengkap' => 'Raka Pratama',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2009-05-15',
            'alamat' => 'Jl. Asia Afrika No. 10, Bandung',
            'nomor_telepon' => '081298765432',
            'email' => 'raka.pratama@siswa.sch.id',
        ];

        $response = $this->post(route('siswa.store'), $payload);

        $response->assertRedirect(route('siswa.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('siswas', [
            'nis' => '0020261234',
            'nama_lengkap' => 'Raka Pratama',
            'nomor_telepon' => '081298765432',
            'email' => 'raka.pratama@siswa.sch.id',
        ]);

        $siswa = Siswa::find('0020261234');
        $this->assertNotNull($siswa);
        $this->assertSame('0020261234', $siswa->getKey());
    }

    public function test_store_validates_nis_must_be_numeric(): void
    {
        $response = $this->post(route('siswa.store'), [
            'nis' => 'NIS-ABC-123',
            'nama_lengkap' => 'Test Siswa',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2009-01-10',
            'alamat' => 'Jl. Kebon Jeruk No. 1',
            'nomor_telepon' => '081234567890',
            'email' => 'test.siswa@siswa.sch.id',
        ]);

        $response->assertSessionHasErrors('nis');
        $this->assertDatabaseCount('siswas', 0);
    }

    public function test_store_validates_unique_nis_phone_and_email(): void
    {
        Siswa::factory()->create([
            'nis' => '2026999999',
            'nomor_telepon' => '081200001111',
            'email' => 'duplikat@siswa.sch.id',
        ]);

        $response = $this->post(route('siswa.store'), [
            'nis' => '2026999999',
            'nama_lengkap' => 'Siswa Duplikat',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Surabaya',
            'tanggal_lahir' => '2009-03-20',
            'alamat' => 'Jl. Pahlawan No. 5',
            'nomor_telepon' => '081200001111',
            'email' => 'duplikat@siswa.sch.id',
        ]);

        $response->assertSessionHasErrors(['nis', 'nomor_telepon', 'email']);
        $this->assertDatabaseCount('siswas', 1);
    }

    public function test_show_displays_student_detail_by_nis(): void
    {
        $siswa = Siswa::factory()->create([
            'nis' => '2026555555',
            'nama_lengkap' => 'Nadia Putri',
            'tempat_lahir' => 'Yogyakarta',
        ]);

        $this->get(route('siswa.show', $siswa))
            ->assertOk()
            ->assertSee('2026555555')
            ->assertSee('Nadia Putri')
            ->assertSee('Yogyakarta')
            ->assertSee($siswa->email)
            ->assertSee($siswa->nomor_telepon);
    }

    public function test_update_modifies_student_and_enforces_unique_constraints(): void
    {
        $siswaA = Siswa::factory()->create([
            'nis' => '2026111111',
            'nomor_telepon' => '081111111111',
            'email' => 'siswa.a@siswa.sch.id',
        ]);

        $siswaB = Siswa::factory()->create([
            'nis' => '2026222222',
            'nomor_telepon' => '082222222222',
            'email' => 'siswa.b@siswa.sch.id',
        ]);

        // Reject updating to another student's NIS, phone & email
        $this->put(route('siswa.update', $siswaA), [
            'nis' => $siswaB->nis,
            'nama_lengkap' => 'Siswa A Baru',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Malang',
            'tanggal_lahir' => '2009-07-01',
            'alamat' => 'Jl. Baru No. 2',
            'nomor_telepon' => $siswaB->nomor_telepon,
            'email' => $siswaB->email,
        ])->assertSessionHasErrors(['nis', 'nomor_telepon', 'email']);

        // Allow changing NIS to a new unique numeric value and keeping own phone & email
        $this->put(route('siswa.update', $siswaA), [
            'nis' => '2026333333',
            'nama_lengkap' => 'Siswa A Diperbarui',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Malang',
            'tanggal_lahir' => '2009-07-01',
            'alamat' => 'Jl. Baru No. 2',
            'nomor_telepon' => $siswaA->nomor_telepon,
            'email' => $siswaA->email,
        ])->assertRedirect(route('siswa.show', '2026333333'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('siswas', ['nis' => '2026111111']);
        $this->assertDatabaseHas('siswas', [
            'nis' => '2026333333',
            'nama_lengkap' => 'Siswa A Diperbarui',
            'tempat_lahir' => 'Malang',
        ]);
    }

    public function test_destroy_deletes_student(): void
    {
        $siswa = Siswa::factory()->create(['nis' => '2026777777']);

        $this->delete(route('siswa.destroy', $siswa))
            ->assertRedirect(route('siswa.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('siswas', ['nis' => '2026777777']);
    }
}

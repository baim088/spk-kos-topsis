<?php

namespace Tests\Feature;

use App\Enums\JenisKos;
use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\NilaiKos;
use App\Models\User;
use Database\Seeders\KriteriaSeeder;
use Database\Seeders\PengaturanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KosTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_kos_with_auto_calculated_distance_and_delete_cascades_nilai(): void
    {
        $admin = User::factory()->create();
        $this->seed([PengaturanSeeder::class, KriteriaSeeder::class]);

        $kriteriaMap = Kriteria::query()->pluck('id', 'kunci_sistem');

        $response = $this->actingAs($admin)->post('/admin/kos', [
            'nama' => 'Kos Melati Viktor',
            'alamat' => 'Jl. Puspitek Raya No. 12',
            'jenis_kelamin' => JenisKos::Putri->value,
            'tautan_sumber' => 'https://mamikos.com/room/melati-viktor',
            'latitude' => '-6.3459038',
            'longitude' => '106.7000000',
            'deskripsi' => 'AC, WiFi, Kasur',
            'aktif' => '1',
            'nilai' => [
                $kriteriaMap[Kriteria::KUNCI_HARGA] => '1200000',
                $kriteriaMap[Kriteria::KUNCI_LUAS] => '12',
                $kriteriaMap[Kriteria::KUNCI_FASILITAS] => '5',
                $kriteriaMap[Kriteria::KUNCI_KAMAR_MANDI] => '1',
                $kriteriaMap[Kriteria::KUNCI_KEAMANAN] => '2',
            ],
        ]);

        $response->assertRedirect('/admin/kos');

        $kos = Kos::query()->where('nama', 'Kos Melati Viktor')->firstOrFail();
        $jarakNilai = NilaiKos::query()
            ->where('kos_id', $kos->id)
            ->where('kriteria_id', $kriteriaMap[Kriteria::KUNCI_JARAK])
            ->first();

        $this->assertSame('kos-melati-viktor', $kos->slug);
        $this->assertTrue($kos->data_lengkap);
        $this->assertNotNull($jarakNilai);
        $this->assertGreaterThan(0.5, $jarakNilai->nilai);

        $this->actingAs($admin)
            ->get('/admin/kos')
            ->assertOk()
            ->assertSee('Kos Melati Viktor')
            ->assertSee('Data Lengkap');

        $this->actingAs($admin)->delete("/admin/kos/{$kos->id}")->assertRedirect('/admin/kos');

        $this->assertModelMissing($kos);
        $this->assertSame(0, NilaiKos::query()->where('kos_id', $kos->id)->count());
    }

    public function test_negative_criterion_value_is_rejected_and_zero_is_preserved_as_valid(): void
    {
        $admin = User::factory()->create();
        $this->seed([PengaturanSeeder::class, KriteriaSeeder::class]);
        $kriteriaMap = Kriteria::query()->pluck('id', 'kunci_sistem');

        $invalidResponse = $this->actingAs($admin)->from('/admin/kos/create')->post('/admin/kos', [
            'nama' => 'Kos Negatif',
            'alamat' => 'Jl. Test No. 1',
            'jenis_kelamin' => JenisKos::Putra->value,
            'latitude' => '-6.3459',
            'longitude' => '106.6914',
            'aktif' => '1',
            'nilai' => [
                $kriteriaMap[Kriteria::KUNCI_HARGA] => '-500000',
            ],
        ]);

        $invalidResponse->assertRedirect('/admin/kos/create');
        $invalidResponse->assertSessionHasErrors("nilai.{$kriteriaMap[Kriteria::KUNCI_HARGA]}");

        $zeroResponse = $this->actingAs($admin)->post('/admin/kos', [
            'nama' => 'Kos Nol Keamanan',
            'alamat' => 'Jl. Test No. 2',
            'jenis_kelamin' => JenisKos::Campur->value,
            'latitude' => '-6.3459038',
            'longitude' => '106.6914715',
            'aktif' => '1',
            'nilai' => [
                $kriteriaMap[Kriteria::KUNCI_HARGA] => '900000',
                $kriteriaMap[Kriteria::KUNCI_LUAS] => '9',
                $kriteriaMap[Kriteria::KUNCI_FASILITAS] => '3',
                $kriteriaMap[Kriteria::KUNCI_KAMAR_MANDI] => '0',
                $kriteriaMap[Kriteria::KUNCI_KEAMANAN] => '0',
            ],
        ]);

        $zeroResponse->assertRedirect('/admin/kos');
        $kos = Kos::query()->where('nama', 'Kos Nol Keamanan')->firstOrFail();

        $this->assertSame(0.0, $kos->nilaiUntukKriteria($kriteriaMap[Kriteria::KUNCI_KAMAR_MANDI]));
        $this->assertTrue($kos->isDataLengkap(Kriteria::query()->aktif()->get()));
    }

    public function test_admin_can_edit_update_filter_and_clear_optional_criterion_value(): void
    {
        $admin = User::factory()->create();
        $this->seed([PengaturanSeeder::class, KriteriaSeeder::class]);
        $kriteriaMap = Kriteria::query()->pluck('id', 'kunci_sistem');

        $kos = Kos::factory()->create([
            'nama' => 'Kos Anggrek Lama',
            'alamat' => 'Jl. Anggrek No. 1',
            'jenis_kelamin' => JenisKos::Putri,
            'tautan_sumber' => 'https://mamikos.com/room/anggrek-unik',
            'latitude' => -6.3459038,
            'longitude' => 106.6914715,
            'aktif' => true,
        ]);

        $this->actingAs($admin)
            ->get("/admin/kos/{$kos->id}/edit")
            ->assertOk()
            ->assertSee('Kos Anggrek Lama')
            ->assertSee('Batal');

        $updateResponse = $this->actingAs($admin)->put("/admin/kos/{$kos->id}", [
            'nama' => 'Kos Anggrek Baru',
            'alamat' => 'Jl. Anggrek No. 99',
            'jenis_kelamin' => JenisKos::Campur->value,
            'tautan_sumber' => 'https://mamikos.com/room/anggrek-unik',
            'latitude' => '-6.3500000',
            'longitude' => '106.7000000',
            'deskripsi' => 'AC, WiFi',
            'aktif' => '1',
            'nilai' => [
                $kriteriaMap[Kriteria::KUNCI_HARGA] => '1100000',
                $kriteriaMap[Kriteria::KUNCI_LUAS] => '',
                $kriteriaMap[Kriteria::KUNCI_FASILITAS] => '4',
                $kriteriaMap[Kriteria::KUNCI_KAMAR_MANDI] => '1',
                $kriteriaMap[Kriteria::KUNCI_KEAMANAN] => '2',
            ],
        ]);

        $updateResponse->assertRedirect('/admin/kos');

        $kosSegar = $kos->fresh()->load('nilaiKos');
        $this->assertSame('Kos Anggrek Baru', $kosSegar->nama);
        $this->assertFalse($kosSegar->data_lengkap);
        $this->assertNull($kosSegar->nilaiUntukKriteria($kriteriaMap[Kriteria::KUNCI_LUAS]));
        $this->assertGreaterThan(0.5, $kosSegar->nilaiUntukKriteria($kriteriaMap[Kriteria::KUNCI_JARAK]));

        $this->actingAs($admin)
            ->get('/admin/kos?cari=Anggrek&jenis_kelamin=campur&kelengkapan=tidak_lengkap')
            ->assertOk()
            ->assertSee('Kos Anggrek Baru');

        $this->actingAs($admin)
            ->get('/admin/kos?page=99')
            ->assertOk()
            ->assertSee('Halaman tidak ditemukan');
    }

    public function test_excessive_criterion_value_is_rejected_without_sql_overflow(): void
    {
        $admin = User::factory()->create();
        $this->seed([PengaturanSeeder::class, KriteriaSeeder::class]);
        $kriteriaMap = Kriteria::query()->pluck('id', 'kunci_sistem');

        $response = $this->actingAs($admin)->from('/admin/kos/create')->post('/admin/kos', [
            'nama' => 'Kos Overlimit',
            'alamat' => 'Jl. Test Limit',
            'jenis_kelamin' => JenisKos::Putra->value,
            'latitude' => '-6.3459',
            'longitude' => '106.6914',
            'aktif' => '1',
            'nilai' => [
                $kriteriaMap[Kriteria::KUNCI_HARGA] => '999999999999',
            ],
        ]);

        $response->assertRedirect('/admin/kos/create');
        $response->assertSessionHasErrors("nilai.{$kriteriaMap[Kriteria::KUNCI_HARGA]}");
    }
}

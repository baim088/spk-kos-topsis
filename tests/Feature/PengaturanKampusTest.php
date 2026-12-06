<?php

namespace Tests\Feature;

use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\Pengaturan;
use App\Models\User;
use App\Services\JarakService;
use Database\Seeders\KriteriaSeeder;
use Database\Seeders\PengaturanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaturanKampusTest extends TestCase
{
    use RefreshDatabase;

    public function test_updating_campus_coordinates_recalculates_distances_for_all_kos(): void
    {
        $admin = User::factory()->create();
        $this->seed([PengaturanSeeder::class, KriteriaSeeder::class]);

        $kos = Kos::factory()->create([
            'latitude' => -6.3459038,
            'longitude' => 106.6914715,
        ]);

        app(JarakService::class)->perbaruiJarakUntukKos($kos);
        $kriteriaJarak = Kriteria::query()->where('kunci_sistem', Kriteria::KUNCI_JARAK)->firstOrFail();
        $this->assertEqualsWithDelta(0.0, $kos->load('nilaiKos')->nilaiUntukKriteria($kriteriaJarak->id), 0.001);

        $response = $this->actingAs($admin)->put('/admin/pengaturan', [
            'kampus_nama' => 'Kampus Baru',
            'kampus_lat' => '-6.3550000',
            'kampus_lng' => '106.7000000',
        ]);

        $response->assertRedirect('/admin/pengaturan');
        $this->assertSame('Kampus Baru', Pengaturan::ambil(Pengaturan::KUNCI_KAMPUS_NAMA));

        $jarakBaru = $kos->fresh()->load('nilaiKos')->nilaiUntukKriteria($kriteriaJarak->id);
        $this->assertNotNull($jarakBaru);
        $this->assertGreaterThan(1.0, $jarakBaru);
    }

    public function test_invalid_coordinates_are_rejected(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->from('/admin/pengaturan')->put('/admin/pengaturan', [
            'kampus_nama' => 'Kampus Uji',
            'kampus_lat' => '95',
            'kampus_lng' => '-200',
        ]);

        $response->assertRedirect('/admin/pengaturan');
        $response->assertSessionHasErrors(['kampus_lat', 'kampus_lng']);
    }
}

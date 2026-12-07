<?php

namespace Tests\Feature;

use App\Enums\TipeKriteria;
use App\Models\Kriteria;
use App\Models\User;
use Database\Seeders\KriteriaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KriteriaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_custom_kriteria(): void
    {
        $admin = User::factory()->create();

        $storeResponse = $this->actingAs($admin)->post('/admin/kriteria', [
            'kode' => 'c7',
            'nama' => 'Akses Transportasi',
            'satuan' => 'skor',
            'tipe' => TipeKriteria::Benefit->value,
            'bobot' => '0.1500',
            'urutan' => 7,
            'aktif' => '1',
        ]);

        $storeResponse->assertRedirect('/admin/kriteria');
        $kriteria = Kriteria::query()->where('kode', 'C7')->firstOrFail();
        $this->assertSame('Akses Transportasi', $kriteria->nama);

        $updateResponse = $this->actingAs($admin)->put("/admin/kriteria/{$kriteria->id}", [
            'kode' => 'C7',
            'nama' => 'Akses Angkutan',
            'satuan' => 'poin',
            'tipe' => TipeKriteria::Benefit->value,
            'bobot' => '0.2000',
            'urutan' => 7,
            'aktif' => '1',
        ]);

        $updateResponse->assertRedirect('/admin/kriteria');
        $this->assertSame('Akses Angkutan', $kriteria->fresh()->nama);

        $deleteResponse = $this->actingAs($admin)->delete("/admin/kriteria/{$kriteria->id}");

        $deleteResponse->assertRedirect('/admin/kriteria');
        $this->assertModelMissing($kriteria);
    }

    public function test_duplicate_kode_is_rejected(): void
    {
        $admin = User::factory()->create();
        $this->seed(KriteriaSeeder::class);

        $response = $this->actingAs($admin)->from('/admin/kriteria/create')->post('/admin/kriteria', [
            'kode' => 'C1',
            'nama' => 'Duplikat',
            'satuan' => 'poin',
            'tipe' => TipeKriteria::Cost->value,
            'bobot' => '0.1000',
            'aktif' => '1',
        ]);

        $response->assertRedirect('/admin/kriteria/create');
        $response->assertSessionHasErrors('kode');
    }

    public function test_index_warns_when_active_weight_not_one_and_normalization_balances_to_one(): void
    {
        $admin = User::factory()->create();
        $k1 = Kriteria::factory()->create(['kode' => 'C1', 'bobot' => 0.6000, 'aktif' => true, 'urutan' => 1]);
        $k2 = Kriteria::factory()->create(['kode' => 'C2', 'bobot' => 0.2000, 'aktif' => true, 'urutan' => 2]);
        $kNonaktif = Kriteria::factory()->nonaktif()->create(['kode' => 'C3', 'bobot' => 0.5000, 'urutan' => 3]);

        $this->actingAs($admin)
            ->get('/admin/kriteria')
            ->assertOk()
            ->assertSee('Bobot belum sesuai');

        $normResponse = $this->actingAs($admin)->post('/admin/kriteria/normalisasi');

        $normResponse->assertRedirect('/admin/kriteria');
        $this->assertEqualsWithDelta(0.75, $k1->fresh()->bobot, 0.0001);
        $this->assertEqualsWithDelta(0.25, $k2->fresh()->bobot, 0.0001);
        $this->assertEqualsWithDelta(0.50, $kNonaktif->fresh()->bobot, 0.0001);

        $this->actingAs($admin)
            ->get('/admin/kriteria')
            ->assertOk()
            ->assertSee('Bobot sesuai (100%)');
    }

    public function test_core_system_kriteria_cannot_be_deleted_and_normalization_handles_invalid_states(): void
    {
        $admin = User::factory()->create();
        $this->seed(KriteriaSeeder::class);

        $harga = Kriteria::query()->where('kunci_sistem', Kriteria::KUNCI_HARGA)->firstOrFail();

        $this->actingAs($admin)
            ->delete("/admin/kriteria/{$harga->id}")
            ->assertRedirect('/admin/kriteria')
            ->assertSessionHas('error');

        $this->assertModelExists($harga);

        $this->actingAs($admin)
            ->get('/admin/kriteria?cari=C1&tipe=cost')
            ->assertOk()
            ->assertSee('Harga Sewa')
            ->assertDontSee('Luas Kamar');

        Kriteria::query()->update(['bobot' => 0]);
        $this->actingAs($admin)
            ->post('/admin/kriteria/normalisasi')
            ->assertRedirect('/admin/kriteria')
            ->assertSessionHas('error');

        Kriteria::query()->update(['aktif' => false]);
        $this->actingAs($admin)
            ->post('/admin/kriteria/normalisasi')
            ->assertRedirect('/admin/kriteria')
            ->assertSessionHas('error');
    }
}

<?php

namespace Tests\Feature;

use App\Enums\JenisKos;
use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\NilaiKos;
use App\Models\Pengaturan;
use App\Models\User;
use Database\Seeders\KriteriaSeeder;
use Database\Seeders\PengaturanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class RekomendasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_recommendation_flow_filters_excludes_incomplete_and_preserves_admin_weights(): void
    {
        $this->seed([PengaturanSeeder::class, KriteriaSeeder::class]);
        $kriteriaMap = Kriteria::query()->pluck('id', 'kunci_sistem');

        // Kos 1: Putra, lengkap, murah & dekat
        $kos1 = Kos::factory()->create(['nama' => 'Kos Hemat Dekat', 'jenis_kelamin' => JenisKos::Putra, 'aktif' => true]);
        $this->isiSemuaNilai($kos1, $kriteriaMap, 900000, 0.5, 12, 5, 1, 3);

        // Kos 2: Putra, lengkap, lebih mahal & jauh
        $kos2 = Kos::factory()->create(['nama' => 'Kos Jauh Mahal', 'jenis_kelamin' => JenisKos::Putra, 'aktif' => true]);
        $this->isiSemuaNilai($kos2, $kriteriaMap, 1800000, 3.0, 10, 3, 0, 1);

        // Kos 3: Putra, tidak lengkap (harus dikecualikan)
        $kosTidakLengkap = Kos::factory()->create(['nama' => 'Kos Tidak Lengkap', 'jenis_kelamin' => JenisKos::Putra, 'aktif' => true]);
        NilaiKos::query()->create(['kos_id' => $kosTidakLengkap->id, 'kriteria_id' => $kriteriaMap[Kriteria::KUNCI_HARGA], 'nilai' => 800000]);

        // Kos 4: Putri, lengkap (harus tersaring oleh filter jenis=putra)
        $kosPutri = Kos::factory()->create(['nama' => 'Kos Khusus Putri', 'jenis_kelamin' => JenisKos::Putri, 'aktif' => true]);
        $this->isiSemuaNilai($kosPutri, $kriteriaMap, 700000, 0.2, 15, 6, 1, 3);

        $this->get('/')->assertOk()->assertSee('Temukan Kos yang Paling Sesuai dengan Prioritasmu');
        $this->get('/rekomendasi')->assertOk()->assertSee('Bagian A: Filter Pencarian');

        // Ubah bobot sesi menjadi tidak total 1 (0.60 + 0.40 + 0 + 0 + 0 + 0 = 1.00 atau 6,4,0,0,0,0)
        $bobotSesi = [
            $kriteriaMap[Kriteria::KUNCI_HARGA] => '0.60',
            $kriteriaMap[Kriteria::KUNCI_JARAK] => '0.60',
            $kriteriaMap[Kriteria::KUNCI_LUAS] => '0.00',
            $kriteriaMap[Kriteria::KUNCI_FASILITAS] => '0.00',
            $kriteriaMap[Kriteria::KUNCI_KAMAR_MANDI] => '0.00',
            $kriteriaMap[Kriteria::KUNCI_KEAMANAN] => '0.00',
        ];

        $postResponse = $this->post('/rekomendasi', [
            'jenis' => 'putra',
            'harga_maksimum' => '2000000',
            'jarak_maksimum' => '5',
            'bobot' => $bobotSesi,
        ]);

        $postResponse->assertRedirect('/rekomendasi/hasil');
        $postResponse->assertSessionHas('rekomendasi.terakhir', function (array $hasil): bool {
            return count($hasil['hasil']) === 2
                && count($hasil['daftar_tidak_lengkap']) === 1
                && $hasil['daftar_tidak_lengkap'][0]['nama'] === 'Kos Tidak Lengkap';
        });

        $this->get('/rekomendasi/hasil')
            ->assertOk()
            ->assertSee('Kos Hemat Dekat')
            ->assertSee('Kos Jauh Mahal')
            ->assertSee('Alternatif Dikecualikan (1)')
            ->assertSee('Kos Tidak Lengkap')
            ->assertDontSee('Kos Khusus Putri');

        $this->get('/rekomendasi/detail')
            ->assertOk()
            ->assertSee('Tahap 1: Matriks Keputusan (X)')
            ->assertSee('Kos Hemat Dekat');

        // Pastikan bobot default admin di database tidak berubah oleh sesi pengguna
        $hargaKriteria = Kriteria::query()->findOrFail($kriteriaMap[Kriteria::KUNCI_HARGA]);
        $this->assertEqualsWithDelta(0.30, $hargaKriteria->bobot, 0.0001);
    }

    public function test_shows_message_when_fewer_than_two_alternatives_match_filter(): void
    {
        $this->seed([PengaturanSeeder::class, KriteriaSeeder::class]);
        $kriteriaMap = Kriteria::query()->pluck('id', 'kunci_sistem');

        $kos1 = Kos::factory()->create(['nama' => 'Kos Tunggal', 'jenis_kelamin' => JenisKos::Putra, 'aktif' => true]);
        $this->isiSemuaNilai($kos1, $kriteriaMap, 1000000, 1.0, 12, 4, 1, 2);

        $response = $this->post('/rekomendasi', [
            'jenis' => 'putra',
        ]);

        $response->assertRedirect('/rekomendasi/hasil');

        $this->get('/rekomendasi/hasil')
            ->assertOk()
            ->assertSee('Alternatif tidak mencukupi untuk TOPSIS');
    }

    public function test_public_kos_detail_shows_active_kos_and_hides_inactive_kos(): void
    {
        $this->seed([PengaturanSeeder::class, KriteriaSeeder::class]);
        $kriteriaMap = Kriteria::query()->pluck('id', 'kunci_sistem');

        $kosAktif = Kos::factory()->create([
            'nama' => 'Kos Publik Aktif',
            'deskripsi' => 'AC; WiFi; Tanpa Kasur; WiFi',
            'aktif' => true,
        ]);
        $this->isiSemuaNilai($kosAktif, $kriteriaMap, 1200000, 1.2, 12, 3, 1, 2);

        $kosNonaktif = Kos::factory()->nonaktif()->create(['nama' => 'Kos Nonaktif']);

        $this->get("/kos/{$kosAktif->slug}")
            ->assertOk()
            ->assertSee('Kos Publik Aktif')
            ->assertSee('WiFi')
            ->assertSee('Tanpa Kasur')
            ->assertSee('3 item tercatat');

        $this->get("/kos/{$kosNonaktif->slug}")->assertNotFound();
    }

    public function test_hasil_and_detail_show_empty_state_when_no_session_result_exists(): void
    {
        $this->get('/rekomendasi/hasil')
            ->assertOk()
            ->assertSee('Belum ada hasil perhitungan');

        $this->get('/rekomendasi/detail')
            ->assertOk()
            ->assertSee('Sesi detail perhitungan tidak tersedia');
    }

    public function test_admin_can_calculate_topsis_inside_admin_panel(): void
    {
        $admin = User::factory()->create();
        $this->seed([PengaturanSeeder::class, KriteriaSeeder::class]);
        $kriteriaMap = Kriteria::query()->pluck('id', 'kunci_sistem');

        $kos1 = Kos::factory()->create(['nama' => 'Kos Admin Satu', 'jenis_kelamin' => JenisKos::Campur, 'aktif' => true]);
        $this->isiSemuaNilai($kos1, $kriteriaMap, 900000, 0.4, 12, 5, 1, 3);

        $kos2 = Kos::factory()->create(['nama' => 'Kos Admin Dua', 'jenis_kelamin' => JenisKos::Campur, 'aktif' => true]);
        $this->isiSemuaNilai($kos2, $kriteriaMap, 1800000, 3.0, 10, 3, 0, 1);

        $this->actingAs($admin)
            ->get('/admin/rekomendasi')
            ->assertOk()
            ->assertSee('Hitung Rekomendasi Kos (Admin)');

        $this->actingAs($admin)
            ->post('/admin/rekomendasi', ['jenis' => 'campur'])
            ->assertRedirect('/admin/rekomendasi/hasil');

        $this->actingAs($admin)
            ->get('/admin/rekomendasi/hasil')
            ->assertOk()
            ->assertSee('Kos Admin Satu')
            ->assertSee('Edit Data Kos')
            ->assertSee('/admin/rekomendasi/detail');

        $this->actingAs($admin)
            ->get('/admin/rekomendasi/detail')
            ->assertOk()
            ->assertSee('Tahap 1: Matriks Keputusan (X)')
            ->assertSee('Kos Admin Satu');
    }

    public function test_rekomendasi_guards_missing_campus_extreme_weights_and_price_distance_bounds(): void
    {
        $this->seed([PengaturanSeeder::class, KriteriaSeeder::class]);
        $kriteriaMap = Kriteria::query()->pluck('id', 'kunci_sistem');

        $kosMurahDekat = Kos::factory()->create(['nama' => 'Kos Terjangkau Dekat', 'jenis_kelamin' => JenisKos::Campur, 'aktif' => true]);
        $this->isiSemuaNilai($kosMurahDekat, $kriteriaMap, 800000, 0.5, 12, 4, 1, 2);

        $kosMurahDekatDua = Kos::factory()->create(['nama' => 'Kos Terjangkau Dekat 2', 'jenis_kelamin' => JenisKos::Campur, 'aktif' => true]);
        $this->isiSemuaNilai($kosMurahDekatDua, $kriteriaMap, 950000, 0.9, 10, 3, 1, 2);

        $kosMahal = Kos::factory()->create(['nama' => 'Kos Di Luar Anggaran', 'jenis_kelamin' => JenisKos::Campur, 'aktif' => true]);
        $this->isiSemuaNilai($kosMahal, $kriteriaMap, 2500000, 0.4, 16, 6, 1, 3);

        // Landing page menampilkan pratinjau peringkat teratas saat >= 2 data lengkap
        $this->get('/')
            ->assertOk()
            ->assertSee('Kos Terjangkau Dekat')
            ->assertSee('Peringkat Teratas Saat Ini (Bobot Default)');

        // Bobot ekstrem (overflow) dan total nol ditolak validasi Request
        $this->from('/rekomendasi')
            ->post('/rekomendasi', [
                'bobot' => [$kriteriaMap[Kriteria::KUNCI_HARGA] => '1e308'],
            ])
            ->assertRedirect('/rekomendasi')
            ->assertSessionHasErrors("bobot.{$kriteriaMap[Kriteria::KUNCI_HARGA]}");

        $this->from('/rekomendasi')
            ->post('/rekomendasi', [
                'bobot' => [$kriteriaMap[Kriteria::KUNCI_HARGA] => '0'],
            ])
            ->assertRedirect('/rekomendasi')
            ->assertSessionHasErrors('bobot');

        // Batas harga dan jarak benar-benar menyaring alternatif di luar ambang
        $this->post('/rekomendasi', [
            'jenis' => 'semua',
            'harga_maksimum' => '1000000',
            'jarak_maksimum' => '1.0',
        ])->assertRedirect('/rekomendasi/hasil');

        $this->get('/rekomendasi/hasil')
            ->assertOk()
            ->assertSee('Kos Terjangkau Dekat')
            ->assertDontSee('Kos Di Luar Anggaran');

        // Jika koordinat kampus belum dikonfigurasi, POST rekomendasi mengembalikan ke form dengan flash error konfigurasi_invalid
        Pengaturan::query()->delete();
        $this->post('/rekomendasi', ['jenis' => 'semua'])
            ->assertRedirect('/rekomendasi')
            ->assertSessionHas('error', 'Koordinat lokasi kampus acuan belum dikonfigurasi oleh admin.');
        $this->get('/rekomendasi')
            ->assertOk()
            ->assertSee('Koordinat lokasi kampus acuan belum dikonfigurasi oleh admin.');
    }

    /**
     * @param  Collection<string, int>  $kriteriaMap
     */
    private function isiSemuaNilai(
        Kos $kos,
        $kriteriaMap,
        float $harga,
        float $jarak,
        float $luas,
        float $fasilitas,
        float $kamarMandi,
        float $keamanan
    ): void {
        $pasangan = [
            Kriteria::KUNCI_HARGA => $harga,
            Kriteria::KUNCI_JARAK => $jarak,
            Kriteria::KUNCI_LUAS => $luas,
            Kriteria::KUNCI_FASILITAS => $fasilitas,
            Kriteria::KUNCI_KAMAR_MANDI => $kamarMandi,
            Kriteria::KUNCI_KEAMANAN => $keamanan,
        ];

        foreach ($pasangan as $kunci => $nilai) {
            NilaiKos::query()->create([
                'kos_id' => $kos->id,
                'kriteria_id' => $kriteriaMap[$kunci],
                'nilai' => $nilai,
            ]);
        }

        $kos->forceFill(['data_lengkap' => true])->save();
    }
}

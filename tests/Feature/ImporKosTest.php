<?php

namespace Tests\Feature;

use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\User;
use Database\Seeders\KriteriaSeeder;
use Database\Seeders\PengaturanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ImporKosTest extends TestCase
{
    use RefreshDatabase;

    public function test_csv_import_creates_new_records_reports_invalid_rows_and_upserts_existing_urls(): void
    {
        $admin = User::factory()->create();
        $this->seed([PengaturanSeeder::class, KriteriaSeeder::class]);

        $csvPertama = implode("\n", [
            'nama,alamat,jenis,url_sumber,latitude,longitude,harga,luas_m2,jumlah_fasilitas_kamar,kamar_mandi_dalam,skor_keamanan,fasilitas_teks',
            'Kos Mawar,Jl. Mawar 1,putri,https://mamikos.com/room/kos-mawar,-6.3450,106.6920,1200000,12,5,1,2,"AC, WiFi"',
            'Kos Rusak,Jl. Rusak 2,putra,https://mamikos.com/room/kos-rusak,,,1000000,9,3,0,1,"Kasur"',
        ]);

        $file1 = UploadedFile::fake()->createWithContent('kos-batch-1.csv', $csvPertama);

        $response1 = $this->actingAs($admin)->post('/admin/impor', [
            'file_csv' => $file1,
        ]);

        $response1->assertRedirect('/admin/impor');
        $response1->assertSessionHas('hasil_impor', function (array $hasil): bool {
            return $hasil['total_baris'] === 2
                && $hasil['berhasil'] === 1
                && $hasil['gagal'] === 1;
        });

        $this->assertSame(1, Kos::query()->count());
        $kosMawar = Kos::query()->where('tautan_sumber', 'https://mamikos.com/room/kos-mawar')->firstOrFail();
        $this->assertTrue($kosMawar->data_lengkap);

        $csvKedua = implode("\n", [
            'nama,alamat,jenis,url_sumber,latitude,longitude,harga,luas_m2,jumlah_fasilitas_kamar,kamar_mandi_dalam,skor_keamanan,fasilitas_teks',
            'Kos Mawar Baru,Jl. Mawar 10,putri,https://mamikos.com/room/kos-mawar,-6.3450,106.6920,1350000,14,6,1,3,"AC, WiFi, CCTV"',
        ]);

        $file2 = UploadedFile::fake()->createWithContent('kos-batch-2.csv', $csvKedua);

        $response2 = $this->actingAs($admin)->post('/admin/impor', [
            'file_csv' => $file2,
        ]);

        $response2->assertRedirect('/admin/impor');
        $this->assertSame(1, Kos::query()->count());
        $this->assertSame('Kos Mawar Baru', $kosMawar->fresh()->nama);

        $kriteriaHarga = Kriteria::query()->where('kunci_sistem', Kriteria::KUNCI_HARGA)->firstOrFail();
        $this->assertSame(1350000.0, $kosMawar->fresh()->load('nilaiKos')->nilaiUntukKriteria($kriteriaHarga->id));
    }

    public function test_csv_template_download_returns_required_headers(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get('/admin/impor/template');

        $response->assertOk();
        $content = $response->streamedContent();
        $this->assertStringContainsString('nama,alamat,jenis,url_sumber,latitude,longitude,harga', $content);
    }
}

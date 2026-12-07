<?php

namespace App\Services;

use App\Enums\JenisKos;
use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\NilaiKos;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\DB;

class ImporKosService
{
    /** @var list<string> */
    public const array KOLOM_WAJIB = [
        'nama',
        'alamat',
        'jenis',
        'url_sumber',
        'latitude',
        'longitude',
        'harga',
        'luas_m2',
        'jumlah_fasilitas_kamar',
        'kamar_mandi_dalam',
        'skor_keamanan',
        'fasilitas_teks',
    ];

    public function __construct(
        private readonly JarakService $jarakService,
    ) {}

    /**
     * Memproses file CSV listing kos dan melakukan upsert berdasarkan url_sumber.
     *
     * @return array{
     *     status_header: bool,
     *     pesan_header: string|null,
     *     total_baris: int,
     *     berhasil: int,
     *     dibuat: int,
     *     diperbarui: int,
     *     gagal: int,
     *     daftar_error: list<array{baris: int, nama: string, alasan: string}>
     * }
     */
    public function prosesFile(string $filePath): array
    {
        $handle = fopen($filePath, 'rb');

        if ($handle === false) {
            return $this->hasilErrorHeader('File CSV tidak dapat dibaca.');
        }

        try {
            $barisPertama = fgets($handle);
            if ($barisPertama === false) {
                return $this->hasilErrorHeader('File CSV kosong.');
            }

            // Hapus UTF-8 BOM yang sering ditambahkan Excel Windows
            $barisPertamaBersih = preg_replace('/^\xEF\xBB\xBF/', '', $barisPertama) ?? $barisPertama;
            $delimiter = $this->deteksiDelimiter($barisPertamaBersih);

            rewind($handle);
            $headerRaw = fgetcsv($handle, 0, $delimiter);
            if (! is_array($headerRaw)) {
                return $this->hasilErrorHeader('Header CSV tidak valid.');
            }

            if (isset($headerRaw[0])) {
                $headerRaw[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headerRaw[0]) ?? (string) $headerRaw[0];
            }

            $headers = array_map(
                static fn ($col): string => strtolower(trim((string) $col)),
                $headerRaw
            );

            $kolomHilang = [];
            $aliasKolom = [
                'jenis' => ['jenis', 'jenis_kelamin'],
                'url_sumber' => ['url_sumber', 'tautan_sumber'],
                'fasilitas_teks' => ['fasilitas_teks', 'deskripsi'],
            ];

            foreach (self::KOLOM_WAJIB as $kolomWajib) {
                $kandidat = $aliasKolom[$kolomWajib] ?? [$kolomWajib];
                if (array_intersect($kandidat, $headers) === []) {
                    $kolomHilang[] = $kolomWajib;
                }
            }

            if ($kolomHilang !== []) {
                return $this->hasilErrorHeader(
                    'Kolom wajib tidak ditemukan pada header CSV: '.implode(', ', $kolomHilang).'.'
                );
            }

            $kampus = Pengaturan::koordinatKampus();
            $kriteriaAktif = Kriteria::query()->aktif()->terurut()->get();
            $kriteriaMap = Kriteria::query()
                ->whereNotNull('kunci_sistem')
                ->get()
                ->keyBy('kunci_sistem');

            $kriteriaJarak = $kriteriaMap->get(Kriteria::KUNCI_JARAK);

            $pemetaanCsv = [
                'harga' => $kriteriaMap->get(Kriteria::KUNCI_HARGA),
                'luas_m2' => $kriteriaMap->get(Kriteria::KUNCI_LUAS),
                'jumlah_fasilitas_kamar' => $kriteriaMap->get(Kriteria::KUNCI_FASILITAS),
                'kamar_mandi_dalam' => $kriteriaMap->get(Kriteria::KUNCI_KAMAR_MANDI),
                'skor_keamanan' => $kriteriaMap->get(Kriteria::KUNCI_KEAMANAN),
            ];

            $totalBaris = 0;
            $berhasil = 0;
            $dibuat = 0;
            $diperbarui = 0;
            $gagal = 0;
            $daftarError = [];
            $pratinjauBerhasil = [];
            $nomorBaris = 1;

            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                $nomorBaris++;

                if ($this->apakahBarisKosong($row)) {
                    continue;
                }

                $totalBaris++;
                $data = $this->petakanBaris($headers, $row);
                $namaLabel = trim((string) ($data['nama'] ?? '')) ?: '-';

                $validasi = $this->validasiBaris($data);
                if (! $validasi['valid']) {
                    $gagal++;
                    $daftarError[] = [
                        'baris' => $nomorBaris,
                        'nama' => $namaLabel,
                        'tautan_sumber' => trim((string) ($data['url_sumber'] ?? $data['tautan_sumber'] ?? '')) ?: '-',
                        'alasan' => implode(' ', $validasi['errors']),
                    ];

                    continue;
                }

                $parsed = $validasi['data'];
                $adalahPembaruan = false;
                $jarakTersimpan = null;

                DB::transaction(function () use ($parsed, $pemetaanCsv, $kriteriaAktif, $kriteriaJarak, $kampus, &$adalahPembaruan, &$jarakTersimpan): void {
                    $kosEksisting = $parsed['tautan_sumber'] !== null
                        ? Kos::query()->where('tautan_sumber', $parsed['tautan_sumber'])->first()
                        : null;

                    $atributKos = [
                        'nama' => $parsed['nama'],
                        'slug' => Kos::buatSlugUnik($parsed['nama'], $kosEksisting?->id),
                        'jenis_kelamin' => $parsed['jenis_kelamin'],
                        'alamat' => $parsed['alamat'],
                        'latitude' => $parsed['latitude'],
                        'longitude' => $parsed['longitude'],
                        'deskripsi' => $parsed['deskripsi'],
                        'tautan_sumber' => $parsed['tautan_sumber'],
                        'aktif' => $kosEksisting !== null ? $kosEksisting->aktif : true,
                    ];

                    if ($kosEksisting !== null) {
                        $kosEksisting->update($atributKos);
                        $kos = $kosEksisting;
                        $adalahPembaruan = true;
                    } else {
                        $kos = Kos::query()->create($atributKos);
                    }

                    foreach ($pemetaanCsv as $kolomCsv => $kriteriaModel) {
                        if ($kriteriaModel === null) {
                            continue;
                        }

                        $nilaiKolom = $parsed['nilai'][$kolomCsv];

                        if ($nilaiKolom === null) {
                            NilaiKos::query()
                                ->where('kos_id', $kos->id)
                                ->where('kriteria_id', $kriteriaModel->id)
                                ->delete();

                            continue;
                        }

                        NilaiKos::query()->updateOrCreate(
                            [
                                'kos_id' => $kos->id,
                                'kriteria_id' => $kriteriaModel->id,
                            ],
                            [
                                'nilai' => $nilaiKolom,
                            ]
                        );
                    }

                    $jarakTersimpan = $this->jarakService->perbaruiJarakUntukKos($kos, $kriteriaJarak, $kampus);
                    $kos->sinkronkanDataLengkap($kriteriaAktif);
                });

                $berhasil++;
                if ($adalahPembaruan) {
                    $diperbarui++;
                } else {
                    $dibuat++;
                }

                if (count($pratinjauBerhasil) < 5) {
                    $pratinjauBerhasil[] = [
                        'nama' => $parsed['nama'],
                        'alamat' => $parsed['alamat'],
                        'jenis_label' => ucfirst($parsed['jenis_kelamin']),
                        'harga' => $parsed['nilai']['harga'],
                        'jarak' => $jarakTersimpan,
                        'luas' => $parsed['nilai']['luas_m2'],
                        'status' => $adalahPembaruan ? 'Diperbarui' : 'Baru',
                    ];
                }
            }

            return [
                'status_header' => true,
                'pesan_header' => null,
                'total_baris' => $totalBaris,
                'berhasil' => $berhasil,
                'dibuat' => $dibuat,
                'diperbarui' => $diperbarui,
                'gagal' => $gagal,
                'daftar_error' => $daftarError,
                'pratinjau_berhasil' => $pratinjauBerhasil,
            ];
        } finally {
            fclose($handle);
        }
    }

    private function deteksiDelimiter(string $headerLine): string
    {
        $jumlahKoma = substr_count($headerLine, ',');
        $jumlahTitikKoma = substr_count($headerLine, ';');

        return $jumlahTitikKoma > $jumlahKoma ? ';' : ',';
    }

    /**
     * @param  array<int, string|null>  $row
     */
    private function apakahBarisKosong(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  list<string>  $headers
     * @param  array<int, string|null>  $row
     * @return array<string, string>
     */
    private function petakanBaris(array $headers, array $row): array
    {
        $mapped = [];
        foreach ($headers as $index => $header) {
            if ($header === '') {
                continue;
            }
            $mapped[$header] = trim((string) ($row[$index] ?? ''));
        }

        return $mapped;
    }

    /**
     * @param  array<string, string>  $data
     * @return array{
     *     valid: bool,
     *     errors: list<string>,
     *     data: array{
     *         nama: string,
     *         alamat: string,
     *         jenis_kelamin: string,
     *         tautan_sumber: string|null,
     *         latitude: float,
     *         longitude: float,
     *         deskripsi: string|null,
     *         nilai: array<string, float|null>
     *     }
     * }
     */
    private function validasiBaris(array $data): array
    {
        $errors = [];
        $nilaiMaksimal = 9999999999.9999;

        $nama = trim($data['nama'] ?? '');
        if ($nama === '') {
            $errors[] = 'Nama kos kosong.';
        } elseif (mb_strlen($nama) > 255) {
            $errors[] = 'Nama kos maksimal 255 karakter.';
        }

        $alamat = trim($data['alamat'] ?? '');
        if ($alamat === '') {
            $errors[] = 'Alamat kosong.';
        }

        $jenisRaw = $this->ambilNilaiPertama($data, ['jenis', 'jenis_kelamin']);
        $jenis = strtolower($jenisRaw);
        if (! in_array($jenis, array_column(JenisKos::cases(), 'value'), true)) {
            $errors[] = 'Jenis kos harus putra, putri, atau campur.';
        }

        $urlRaw = $this->ambilNilaiPertama($data, ['url_sumber', 'tautan_sumber']);
        $tautanSumber = $urlRaw !== '' ? $urlRaw : null;
        if ($tautanSumber !== null) {
            $skema = strtolower((string) parse_url($tautanSumber, PHP_URL_SCHEME));
            if (mb_strlen($tautanSumber) > 255) {
                $errors[] = 'Tautan sumber maksimal 255 karakter.';
            } elseif (filter_var($tautanSumber, FILTER_VALIDATE_URL) === false || ! in_array($skema, ['http', 'https'], true)) {
                $errors[] = 'Tautan sumber tidak valid (harus http/https).';
            }
        }

        $latRaw = trim($data['latitude'] ?? '');
        $lngRaw = trim($data['longitude'] ?? '');
        $lat = 0.0;
        $lng = 0.0;

        if ($latRaw === '' || ! is_numeric($latRaw) || ! is_finite((float) $latRaw) || (float) $latRaw < -90.0 || (float) $latRaw > 90.0) {
            $errors[] = 'Latitude wajib berupa angka antara -90 dan 90.';
        } else {
            $lat = (float) $latRaw;
        }

        if ($lngRaw === '' || ! is_numeric($lngRaw) || ! is_finite((float) $lngRaw) || (float) $lngRaw < -180.0 || (float) $lngRaw > 180.0) {
            $errors[] = 'Longitude wajib berupa angka antara -180 dan 180.';
        } else {
            $lng = (float) $lngRaw;
        }

        $hargaRaw = trim($data['harga'] ?? '');
        $harga = null;
        if ($hargaRaw === '') {
            $errors[] = 'Harga sewa wajib diisi.';
        } elseif (! is_numeric($hargaRaw) || ! is_finite((float) $hargaRaw) || (float) $hargaRaw < 0.0) {
            $errors[] = 'Harga sewa harus berupa angka non-negatif.';
        } elseif ((float) $hargaRaw > $nilaiMaksimal) {
            $errors[] = 'Harga sewa melebihi batas maksimum penyimpanan (9.999.999.999).';
        } else {
            $harga = (float) $hargaRaw;
        }

        $nilaiKriteria = ['harga' => $harga];
        $kolomOpsional = [
            'luas_m2' => 'Luas kamar',
            'jumlah_fasilitas_kamar' => 'Jumlah fasilitas kamar',
            'kamar_mandi_dalam' => 'Kamar mandi dalam',
            'skor_keamanan' => 'Skor keamanan',
        ];

        foreach ($kolomOpsional as $kolom => $label) {
            $raw = trim($data[$kolom] ?? '');
            if ($raw === '') {
                $nilaiKriteria[$kolom] = null;

                continue;
            }

            if (! is_numeric($raw) || ! is_finite((float) $raw) || (float) $raw < 0.0) {
                $errors[] = "{$label} harus berupa angka non-negatif.";
                $nilaiKriteria[$kolom] = null;

                continue;
            }

            if ((float) $raw > $nilaiMaksimal) {
                $errors[] = "{$label} melebihi batas maksimum penyimpanan (9.999.999.999).";
                $nilaiKriteria[$kolom] = null;

                continue;
            }

            $nilaiKriteria[$kolom] = (float) $raw;
        }

        $fasilitasRaw = $this->ambilNilaiPertama($data, ['fasilitas_teks', 'deskripsi']);

        return [
            'valid' => $errors === [],
            'errors' => $errors,
            'data' => [
                'nama' => $nama,
                'alamat' => $alamat,
                'jenis_kelamin' => $jenis,
                'tautan_sumber' => $tautanSumber,
                'latitude' => $lat,
                'longitude' => $lng,
                'deskripsi' => $fasilitasRaw !== '' ? $fasilitasRaw : null,
                'nilai' => $nilaiKriteria,
            ],
        ];
    }

    /**
     * @param  array<string, string>  $data
     * @param  list<string>  $kandidatKunci
     */
    private function ambilNilaiPertama(array $data, array $kandidatKunci): string
    {
        foreach ($kandidatKunci as $kunci) {
            $nilai = trim($data[$kunci] ?? '');
            if ($nilai !== '') {
                return $nilai;
            }
        }

        return '';
    }

    /**
     * @return array<string, mixed>
     */
    private function hasilErrorHeader(string $pesan): array
    {
        return [
            'status_header' => false,
            'pesan_header' => $pesan,
            'total_baris' => 0,
            'berhasil' => 0,
            'dibuat' => 0,
            'diperbarui' => 0,
            'gagal' => 0,
            'daftar_error' => [],
            'pratinjau_berhasil' => [],
        ];
    }
}

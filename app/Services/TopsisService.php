<?php

namespace App\Services;

use App\Enums\TipeKriteria;
use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\Pengaturan;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use InvalidArgumentException;

class TopsisService
{
    /**
     * Menjalankan proses filter, validasi kelengkapan data, dan perhitungan TOPSIS dari basis data.
     *
     * @param  array{jenis?: string|null, harga_maksimum?: float|null, jarak_maksimum?: float|null}  $filter
     * @param  array<int|string, float>  $bobotOverride
     * @return array{
     *     status: string,
     *     pesan: string|null,
     *     filter: array{jenis: string, harga_maksimum: float|null, jarak_maksimum: float|null},
     *     kriteria: list<array{id: int, kode: string, kunci_sistem: string|null, nama: string, satuan: string, tipe: string, bobot_awal: float, bobot_normal: float}>,
     *     total_bobot_input: float,
     *     bobot_dinormalisasi: bool,
     *     jumlah_kos_aktif: int,
     *     jumlah_tidak_lengkap: int,
     *     jumlah_layak: int,
     *     hasil: list<array{
     *         peringkat: int,
     *         id: int,
     *         nama: string,
     *         alamat: string,
     *         jenis: string,
     *         jenis_label: string,
     *         harga: float|null,
     *         jarak: float|null,
     *         d_plus: float,
     *         d_minus: float,
     *         preferensi: float
     *     }>,
     *     matriks: array{
     *         keputusan: array<int, array<int, float>>,
     *         pembagi: array<int, float>,
     *         normalisasi: array<int, array<int, float>>,
     *         terbobot: array<int, array<int, float>>,
     *         ideal_positif: array<int, float>,
     *         ideal_negatif: array<int, float>
     *     }|null
     * }
     */
    public function rekomendasi(array $filter = [], array $bobotOverride = []): array
    {
        $jenisFilter = $filter['jenis'] ?? 'semua';
        $hargaMaksimum = isset($filter['harga_maksimum']) && $filter['harga_maksimum'] !== ''
            ? (float) $filter['harga_maksimum']
            : null;
        $jarakMaksimum = isset($filter['jarak_maksimum']) && $filter['jarak_maksimum'] !== ''
            ? (float) $filter['jarak_maksimum']
            : null;

        $normalizedFilter = [
            'jenis' => is_string($jenisFilter) && $jenisFilter !== '' ? $jenisFilter : 'semua',
            'harga_maksimum' => $hargaMaksimum,
            'jarak_maksimum' => $jarakMaksimum,
        ];

        if (Pengaturan::koordinatKampus() === null) {
            return $this->bangunResponsGagal(
                'konfigurasi_invalid',
                'Koordinat lokasi kampus acuan belum dikonfigurasi oleh admin.',
                $normalizedFilter
            );
        }

        $kriteriaAktif = Kriteria::query()->aktif()->terurut()->get();

        if ($kriteriaAktif->isEmpty()) {
            return $this->bangunResponsGagal(
                'konfigurasi_invalid',
                'Belum ada kriteria aktif yang dikonfigurasi oleh admin.',
                $normalizedFilter
            );
        }

        try {
            $kriteriaData = $this->siapkanKriteria($kriteriaAktif, $bobotOverride);
        } catch (InvalidArgumentException $e) {
            return $this->bangunResponsGagal('bobot_invalid', $e->getMessage(), $normalizedFilter);
        }

        $query = Kos::query()
            ->aktif()
            ->with('nilaiKos')
            ->orderBy('id');

        if ($normalizedFilter['jenis'] !== 'semua') {
            $query->where('jenis_kelamin', $normalizedFilter['jenis']);
        }

        $daftarKos = $query->get();
        $jumlahKosAktif = $daftarKos->count();

        $kriteriaHarga = $kriteriaAktif->firstWhere('kunci_sistem', Kriteria::KUNCI_HARGA);
        $kriteriaJarak = $kriteriaAktif->firstWhere('kunci_sistem', Kriteria::KUNCI_JARAK);

        $jumlahTidakLengkap = 0;
        $daftarTidakLengkap = [];
        $alternatif = [];

        foreach ($daftarKos as $kos) {
            if (! $kos->isDataLengkap($kriteriaAktif)) {
                $jumlahTidakLengkap++;
                $nilaiMap = $kos->nilaiKos->keyBy('kriteria_id');
                $kriteriaHilang = [];
                foreach ($kriteriaAktif as $krit) {
                    $itemNilai = $nilaiMap->get($krit->id);
                    if ($itemNilai === null || $itemNilai->nilai === null) {
                        $kriteriaHilang[] = $krit->kode.' '.$krit->nama;
                    }
                }
                $daftarTidakLengkap[] = [
                    'id' => $kos->id,
                    'slug' => $kos->slug,
                    'nama' => $kos->nama,
                    'alamat' => $kos->alamat,
                    'jenis_label' => $kos->jenis_kelamin->label(),
                    'kriteria_hilang' => $kriteriaHilang,
                ];

                continue;
            }

            $harga = $kriteriaHarga !== null ? $kos->nilaiUntukKriteria($kriteriaHarga->id) : null;
            $jarak = $kriteriaJarak !== null ? $kos->nilaiUntukKriteria($kriteriaJarak->id) : null;

            if ($hargaMaksimum !== null && $harga !== null && $harga > $hargaMaksimum) {
                continue;
            }

            if ($jarakMaksimum !== null && $jarak !== null && $jarak > $jarakMaksimum) {
                continue;
            }

            $nilaiPerKriteria = [];
            $nilaiMap = $kos->nilaiKos->keyBy('kriteria_id');

            foreach ($kriteriaAktif as $kriteria) {
                $nilaiPerKriteria[$kriteria->id] = (float) $nilaiMap->get($kriteria->id)->nilai;
            }

            $alternatif[] = [
                'id' => $kos->id,
                'slug' => $kos->slug,
                'nama' => $kos->nama,
                'alamat' => $kos->alamat,
                'jenis' => $kos->jenis_kelamin->value,
                'jenis_label' => $kos->jenis_kelamin->label(),
                'harga' => $harga,
                'jarak' => $jarak,
                'nilai' => $nilaiPerKriteria,
            ];
        }

        if (count($alternatif) < 2) {
            return [
                'status' => 'kurang_alternatif',
                'pesan' => 'Minimal diperlukan 2 alternatif kos yang lengkap dan sesuai filter untuk menjalankan perhitungan TOPSIS.',
                'filter' => $normalizedFilter,
                'kriteria' => $kriteriaData['kriteria'],
                'total_bobot_input' => $kriteriaData['total_bobot_input'],
                'bobot_dinormalisasi' => $kriteriaData['bobot_dinormalisasi'],
                'jumlah_kos_aktif' => $jumlahKosAktif,
                'jumlah_tidak_lengkap' => $jumlahTidakLengkap,
                'daftar_tidak_lengkap' => $daftarTidakLengkap,
                'jumlah_layak' => count($alternatif),
                'hasil' => [],
                'matriks' => null,
            ];
        }

        $perhitungan = $this->hitungMatriks($alternatif, $kriteriaData['kriteria']);

        return [
            'status' => 'sukses',
            'pesan' => null,
            'filter' => $normalizedFilter,
            'kriteria' => $perhitungan['kriteria'],
            'total_bobot_input' => $kriteriaData['total_bobot_input'],
            'bobot_dinormalisasi' => $kriteriaData['bobot_dinormalisasi'],
            'jumlah_kos_aktif' => $jumlahKosAktif,
            'jumlah_tidak_lengkap' => $jumlahTidakLengkap,
            'daftar_tidak_lengkap' => $daftarTidakLengkap,
            'jumlah_layak' => count($alternatif),
            'hasil' => $perhitungan['hasil'],
            'matriks' => $perhitungan['matriks'],
        ];
    }

    /**
     * Menjalankan 6 langkah matematis TOPSIS dengan presisi penuh pada dataset terstruktur.
     *
     * @param  list<array{
     *     id: int,
     *     nama: string,
     *     alamat?: string,
     *     jenis?: string,
     *     jenis_label?: string,
     *     harga?: float|null,
     *     jarak?: float|null,
     *     nilai: array<int, float>
     * }>  $alternatif
     * @param  list<array{id: int, kode?: string, kunci_sistem?: string|null, nama: string, satuan?: string, tipe: string, bobot_awal?: float, bobot_normal?: float, bobot?: float}>  $kriteria
     * @return array{
     *     kriteria: list<array{id: int, kode: string, kunci_sistem: string|null, nama: string, satuan: string, tipe: string, bobot_awal: float, bobot_normal: float}>,
     *     hasil: list<array{
     *         peringkat: int,
     *         id: int,
     *         nama: string,
     *         alamat: string,
     *         jenis: string,
     *         jenis_label: string,
     *         harga: float|null,
     *         jarak: float|null,
     *         d_plus: float,
     *         d_minus: float,
     *         preferensi: float
     *     }>,
     *     matriks: array{
     *         keputusan: array<int, array<int, float>>,
     *         pembagi: array<int, float>,
     *         normalisasi: array<int, array<int, float>>,
     *         terbobot: array<int, array<int, float>>,
     *         ideal_positif: array<int, float>,
     *         ideal_negatif: array<int, float>
     *     }
     * }
     */
    public function hitungMatriks(array $alternatif, array $kriteria): array
    {
        if (count($alternatif) < 2) {
            throw new InvalidArgumentException('Minimal diperlukan 2 alternatif untuk perhitungan TOPSIS.');
        }

        if ($kriteria === []) {
            throw new InvalidArgumentException('Daftar kriteria tidak boleh kosong.');
        }

        $kriteriaTernormalisasi = $this->normalisasiDaftarKriteria($kriteria);

        $keputusan = [];
        foreach ($alternatif as $alt) {
            $baris = [];
            foreach ($kriteriaTernormalisasi as $krit) {
                $kId = $krit['id'];
                if (! array_key_exists($kId, $alt['nilai'])) {
                    throw new InvalidArgumentException("Nilai kriteria {$kId} tidak ditemukan pada alternatif {$alt['id']}.");
                }
                $nilai = (float) $alt['nilai'][$kId];
                if ($nilai < 0.0) {
                    throw new InvalidArgumentException('Nilai kriteria tidak boleh negatif.');
                }
                $baris[$kId] = $nilai;
            }
            $keputusan[$alt['id']] = $baris;
        }

        // Langkah 2: Normalisasi vektor r_ij = x_ij / sqrt(sum(x_ij^2))
        $pembagi = [];
        foreach ($kriteriaTernormalisasi as $krit) {
            $kId = $krit['id'];
            $jumlahKuadrat = 0.0;
            foreach ($alternatif as $alt) {
                $jumlahKuadrat += $keputusan[$alt['id']][$kId] ** 2;
            }
            $pembagi[$kId] = sqrt($jumlahKuadrat);
        }

        $normalisasi = [];
        $terbobot = [];
        foreach ($alternatif as $alt) {
            $altId = $alt['id'];
            $normalisasi[$altId] = [];
            $terbobot[$altId] = [];

            foreach ($kriteriaTernormalisasi as $krit) {
                $kId = $krit['id'];
                $r = $pembagi[$kId] > 0.0 ? ($keputusan[$altId][$kId] / $pembagi[$kId]) : 0.0;
                $normalisasi[$altId][$kId] = $r;
                $terbobot[$altId][$kId] = $krit['bobot_normal'] * $r;
            }
        }

        // Langkah 4: Solusi ideal positif (A+) dan negatif (A-)
        $idealPositif = [];
        $idealNegatif = [];
        foreach ($kriteriaTernormalisasi as $krit) {
            $kId = $krit['id'];
            $kolom = array_map(
                static fn (array $alt): float => $terbobot[$alt['id']][$kId],
                $alternatif
            );

            $maks = max($kolom);
            $min = min($kolom);

            if ($krit['tipe'] === TipeKriteria::Cost->value) {
                $idealPositif[$kId] = $min;
                $idealNegatif[$kId] = $maks;
            } else {
                $idealPositif[$kId] = $maks;
                $idealNegatif[$kId] = $min;
            }
        }

        // Langkah 5 & 6: Jarak solusi ideal (D+, D-) dan nilai preferensi (V)
        $hasil = [];
        foreach ($alternatif as $alt) {
            $altId = $alt['id'];
            $jumlahKuadratPlus = 0.0;
            $jumlahKuadratMinus = 0.0;

            foreach ($kriteriaTernormalisasi as $krit) {
                $kId = $krit['id'];
                $y = $terbobot[$altId][$kId];
                $jumlahKuadratPlus += ($y - $idealPositif[$kId]) ** 2;
                $jumlahKuadratMinus += ($y - $idealNegatif[$kId]) ** 2;
            }

            $dPlus = sqrt($jumlahKuadratPlus);
            $dMinus = sqrt($jumlahKuadratMinus);
            $penyebut = $dPlus + $dMinus;
            $preferensi = $penyebut > 0.0 ? ($dMinus / $penyebut) : 0.0;

            $hasil[] = [
                'peringkat' => 0,
                'id' => $altId,
                'slug' => $alt['slug'] ?? (string) $altId,
                'nama' => $alt['nama'],
                'alamat' => $alt['alamat'] ?? '',
                'jenis' => $alt['jenis'] ?? '',
                'jenis_label' => $alt['jenis_label'] ?? '',
                'harga' => $alt['harga'] ?? null,
                'jarak' => $alt['jarak'] ?? null,
                'd_plus' => $dPlus,
                'd_minus' => $dMinus,
                'preferensi' => $preferensi,
            ];
        }

        usort($hasil, static function (array $a, array $b): int {
            $cmpPreferensi = $b['preferensi'] <=> $a['preferensi'];
            if ($cmpPreferensi !== 0) {
                return $cmpPreferensi;
            }

            $hargaA = $a['harga'] ?? INF;
            $hargaB = $b['harga'] ?? INF;
            $cmpHarga = $hargaA <=> $hargaB;
            if ($cmpHarga !== 0) {
                return $cmpHarga;
            }

            return $a['id'] <=> $b['id'];
        });

        foreach ($hasil as $index => $row) {
            $hasil[$index]['peringkat'] = $index + 1;
        }

        return [
            'kriteria' => $kriteriaTernormalisasi,
            'hasil' => $hasil,
            'matriks' => [
                'keputusan' => $keputusan,
                'pembagi' => $pembagi,
                'normalisasi' => $normalisasi,
                'terbobot' => $terbobot,
                'ideal_positif' => $idealPositif,
                'ideal_negatif' => $idealNegatif,
            ],
        ];
    }

    /**
     * @param  EloquentCollection<int, Kriteria>  $kriteriaAktif
     * @param  array<int|string, float>  $bobotOverride
     * @return array{
     *     kriteria: list<array{id: int, kode: string, kunci_sistem: string|null, nama: string, satuan: string, tipe: string, bobot_awal: float, bobot_normal: float}>,
     *     total_bobot_input: float,
     *     bobot_dinormalisasi: bool
     * }
     */
    private function siapkanKriteria(EloquentCollection $kriteriaAktif, array $bobotOverride): array
    {
        $raw = [];
        $total = 0.0;

        foreach ($kriteriaAktif as $kriteria) {
            $bobot = $kriteria->bobot;

            if (array_key_exists($kriteria->id, $bobotOverride)) {
                $bobot = (float) $bobotOverride[$kriteria->id];
            } elseif (array_key_exists($kriteria->kode, $bobotOverride)) {
                $bobot = (float) $bobotOverride[$kriteria->kode];
            }

            if (! is_finite($bobot) || $bobot < 0.0) {
                throw new InvalidArgumentException("Bobot kriteria {$kriteria->nama} harus berupa angka non-negatif yang valid.");
            }

            $total += $bobot;
            $raw[] = [
                'id' => $kriteria->id,
                'kode' => $kriteria->kode,
                'kunci_sistem' => $kriteria->kunci_sistem,
                'nama' => $kriteria->nama,
                'satuan' => $kriteria->satuan,
                'tipe' => $kriteria->tipe->value,
                'bobot_awal' => $bobot,
            ];
        }

        if (! is_finite($total) || $total <= 0.0) {
            throw new InvalidArgumentException('Total bobot kriteria aktif harus lebih dari 0.');
        }

        $dinormalisasi = abs($total - 1.0) > 1e-6;
        $kriteriaFinal = [];

        foreach ($raw as $item) {
            $item['bobot_normal'] = $dinormalisasi ? ($item['bobot_awal'] / $total) : $item['bobot_awal'];
            $kriteriaFinal[] = $item;
        }

        return [
            'kriteria' => $kriteriaFinal,
            'total_bobot_input' => $total,
            'bobot_dinormalisasi' => $dinormalisasi,
        ];
    }

    /**
     * @param  list<array{id: int, kode?: string, kunci_sistem?: string|null, nama: string, satuan?: string, tipe: string, bobot_awal?: float, bobot_normal?: float, bobot?: float}>  $kriteria
     * @return list<array{id: int, kode: string, kunci_sistem: string|null, nama: string, satuan: string, tipe: string, bobot_awal: float, bobot_normal: float}>
     */
    private function normalisasiDaftarKriteria(array $kriteria): array
    {
        $total = 0.0;
        $prepared = [];

        foreach ($kriteria as $item) {
            $bobotAwal = (float) ($item['bobot_normal'] ?? $item['bobot_awal'] ?? $item['bobot'] ?? 0.0);
            if (! is_finite($bobotAwal) || $bobotAwal < 0.0) {
                throw new InvalidArgumentException('Bobot kriteria harus berupa angka non-negatif yang valid.');
            }
            $total += $bobotAwal;
            $prepared[] = [
                'id' => (int) $item['id'],
                'kode' => (string) ($item['kode'] ?? 'C'.$item['id']),
                'kunci_sistem' => $item['kunci_sistem'] ?? null,
                'nama' => (string) $item['nama'],
                'satuan' => (string) ($item['satuan'] ?? ''),
                'tipe' => (string) $item['tipe'],
                'bobot_awal' => (float) ($item['bobot_awal'] ?? $bobotAwal),
                'bobot_raw' => $bobotAwal,
            ];
        }

        if (! is_finite($total) || $total <= 0.0) {
            throw new InvalidArgumentException('Total bobot kriteria harus lebih dari 0.');
        }

        $needsNormalization = abs($total - 1.0) > 1e-6;

        return array_map(static function (array $item) use ($total, $needsNormalization): array {
            $bobotNormal = $needsNormalization ? ($item['bobot_raw'] / $total) : $item['bobot_raw'];

            return [
                'id' => $item['id'],
                'kode' => $item['kode'],
                'kunci_sistem' => $item['kunci_sistem'],
                'nama' => $item['nama'],
                'satuan' => $item['satuan'],
                'tipe' => $item['tipe'],
                'bobot_awal' => $item['bobot_awal'],
                'bobot_normal' => $bobotNormal,
            ];
        }, $prepared);
    }

    /**
     * @param  array{jenis: string, harga_maksimum: float|null, jarak_maksimum: float|null}  $filter
     * @return array<string, mixed>
     */
    private function bangunResponsGagal(string $status, string $pesan, array $filter): array
    {
        return [
            'status' => $status,
            'pesan' => $pesan,
            'filter' => $filter,
            'kriteria' => [],
            'total_bobot_input' => 0.0,
            'bobot_dinormalisasi' => false,
            'jumlah_kos_aktif' => 0,
            'jumlah_tidak_lengkap' => 0,
            'jumlah_layak' => 0,
            'hasil' => [],
            'matriks' => null,
        ];
    }
}

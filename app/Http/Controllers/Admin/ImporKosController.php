<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImporKosRequest;
use App\Services\ImporKosService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImporKosController extends Controller
{
    public function create(): View
    {
        return view('admin.impor.create', [
            'kolomWajib' => ImporKosService::KOLOM_WAJIB,
            'hasilImpor' => session('hasil_impor'),
        ]);
    }

    public function store(ImporKosRequest $request, ImporKosService $imporService): RedirectResponse
    {
        $file = $request->file('file_csv');
        $hasil = $imporService->prosesFile($file->getRealPath());

        if (! $hasil['status_header']) {
            return redirect()
                ->route('admin.impor.create')
                ->with('error', $hasil['pesan_header'])
                ->with('hasil_impor', $hasil);
        }

        if ($hasil['gagal'] > 0 && $hasil['berhasil'] === 0) {
            return redirect()
                ->route('admin.impor.create')
                ->with('error', "Impor selesai tanpa baris berhasil. Sebanyak {$hasil['gagal']} baris gagal divalidasi.")
                ->with('hasil_impor', $hasil);
        }

        if ($hasil['gagal'] > 0) {
            return redirect()
                ->route('admin.impor.create')
                ->with('peringatan', "Impor selesai: {$hasil['berhasil']} baris berhasil diproses dan {$hasil['gagal']} baris ditolak.")
                ->with('hasil_impor', $hasil);
        }

        return redirect()
            ->route('admin.impor.create')
            ->with('sukses', "Impor CSV berhasil memproses {$hasil['berhasil']} data kos ({$hasil['dibuat']} baru, {$hasil['diperbarui']} diperbarui).")
            ->with('hasil_impor', $hasil);
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $out = fopen('php://output', 'wb');
            if ($out !== false) {
                fputcsv($out, ImporKosService::KOLOM_WAJIB);
                fclose($out);
            }
        }, 'template-impor-kos.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

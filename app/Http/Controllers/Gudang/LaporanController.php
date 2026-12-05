<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Acara;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\DetailPengembalian;
use App\Models\LogAktivitas;
use App\Models\Pengembalian;
use App\Services\ExcelExportService;
use App\Services\RekapBulananService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // ---------- Kategori ----------
    public function kategoriIndex()
    {
        $kategori = Kategori::orderBy('nama_kategori')->paginate(20)->withQueryString();

        return view('gudang.kategori', compact('kategori'));
    }

    public function kategoriStore(Request $request)
    {
        $data = $request->validate(['nama_kategori' => 'required|string|max:100', 'deskripsi' => 'nullable|string']);
        Kategori::create($data);

        return back()->with('ok', 'Kategori ditambahkan.');
    }

    public function kategoriUpdate(Request $request, $id)
    {
        $k = Kategori::findOrFail($id);
        $data = $request->validate(['nama_kategori' => 'required|string|max:100', 'deskripsi' => 'nullable|string']);
        $k->update($data);

        return back()->with('ok', 'Kategori diperbarui.');
    }

    public function kategoriDestroy($id)
    {
        $k = Kategori::findOrFail($id);

        // Kategori yang masih dipakai barang tidak boleh dihapus
        if (Barang::where('kategori_id', $k->id)->exists()) {
            return back()->with('err', "Kategori {$k->nama_kategori} masih dipakai barang, tidak bisa dihapus.");
        }

        $k->delete();

        return back()->with('ok', "Kategori {$k->nama_kategori} dihapus.");
    }

    // ---------- Riwayat & Log ----------
    /**
     * Terapkan filter laporan: tanggal (dari/sampai) dan/atau satu acara.
     */
    private function applyTanggalFilter($query, Request $request)
    {
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');
        $acaraId = $request->input('acara_id');
        $pj = $request->input('pj');
        $q = trim((string) $request->query('q', ''));

        if ($dari) {
            $query->whereDate('tanggal_pulang', '>=', $dari);
        }
        if ($sampai) {
            $query->whereDate('tanggal_pulang', '<=', $sampai);
        }
        if ($acaraId) {
            $query->whereHas('acara', fn ($sub) => $sub->where('acara.id', $acaraId));
        }
        if ($pj) {
            $query->whereHas('acara', fn ($sub) => $sub->where('penanggung_jawab', $pj));
        }
        if ($q !== '') {
            // Bungkus OR dalam satu grup WHERE agar tidak membobol filter tanggal/PJ
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('acara', fn ($a) => $a->where('nama_acara', 'like', "%{$q}%"))
                    ->orWhereHas('detailPengembalian.barang', fn ($b) => $b->where('nama_barang', 'like', "%{$q}%"));
            });
        }

        return $query;
    }

    public function riwayat(Request $request)
    {
        $q = $request->query('q');

        $pengembalian = $this->applyTanggalFilter(
            Pengembalian::with(['acara', 'detailPengembalian.barang'])->orderByDesc('id'),
            $request
        )->paginate(20)->withQueryString();

        // Total dihitung dari SELURUH hasil filter (bukan hanya halaman ini).
        $idQuery = $this->applyTanggalFilter(Pengembalian::query(), $request)->select('id');
        $totalKembali = (int) DetailPengembalian::whereIn('pengembalian_id', $idQuery)->sum('jumlah_kembali');
        $idQuery2 = $this->applyTanggalFilter(Pengembalian::query(), $request)->select('id');
        $totalHilang = (int) DetailPengembalian::whereIn('pengembalian_id', $idQuery2)->sum('jumlah_hilang');

        $dari = $request->input('dari');
        $sampai = $request->input('sampai');
        $pj = $request->input('pj');
        $pjList = Acara::whereNotNull('penanggung_jawab')->where('penanggung_jawab', '!=', '')
            ->distinct()->orderBy('penanggung_jawab')->pluck('penanggung_jawab');

        return view('gudang.riwayat', compact(
            'pengembalian', 'q', 'totalKembali', 'totalHilang', 'dari', 'sampai', 'pj', 'pjList'
        ));
    }

    public function riwayatDetail($id)
    {
        $p = Pengembalian::with(['acara', 'detailPengembalian.barang'])->findOrFail($id);

        return view('gudang.riwayat_detail', compact('p'));
    }

    public function riwayatPdf(Request $request)
    {
        $pengembalian = $this->applyTanggalFilter(
            Pengembalian::with(['acara', 'detailPengembalian.barang'])->orderByDesc('id'),
            $request
        )->get();
        $pdf = Pdf::loadView('gudang.pdf', compact('pengembalian'));

        return $pdf->download('rekap-pengembalian.pdf');
    }

    public function riwayatExcel(Request $request)
    {
        $pengembalian = $this->applyTanggalFilter(
            Pengembalian::with(['acara', 'detailPengembalian.barang'])->orderByDesc('id'),
            $request
        )->get();

        $xlsx = app(ExcelExportService::class)->riwayat($pengembalian);
        $filename = 'rekap-pengembalian-'.now()->format('Y-m-d').'.xlsx';

        return response()->streamDownload(function () use ($xlsx) {
            $xlsx->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function stokExcel()
    {
        $xlsx = app(ExcelExportService::class)->stok();
        $filename = 'stok-barang-'.now()->format('Y-m-d').'.xlsx';

        return response()->streamDownload(function () use ($xlsx) {
            $xlsx->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function log()
    {
        $log = LogAktivitas::orderByDesc('id')->paginate(30)->withQueryString();

        return view('gudang.log', compact('log'));
    }

    /** Export log aktivitas (100 terbaru) ke Excel. */
    public function logExport()
    {
        $xlsx = app(ExcelExportService::class)->log();
        $filename = 'log-aktivitas-'.now()->format('Y-m-d').'.xlsx';

        return response()->streamDownload(function () use ($xlsx) {
            $xlsx->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /** Parse filter bulan YYYY-MM (default bulan berjalan). */
    private function parseBulan(Request $request): array
    {
        $raw = (string) $request->input('bulan', '');
        if (preg_match('/^(\d{4})-(\d{2})$/', $raw, $m)) {
            $tahun = (int) $m[1];
            $bulanNum = (int) $m[2];
            if ($bulanNum >= 1 && $bulanNum <= 12) {
                return [$tahun, $bulanNum, sprintf('%04d-%02d', $tahun, $bulanNum)];
            }
        }

        $now = now();

        return [(int) $now->year, (int) $now->month, $now->format('Y-m')];
    }

    public function rekapBulanan(Request $request)
    {
        [$tahun, $bulanNum, $bulan] = $this->parseBulan($request);
        $rekap = app(RekapBulananService::class)->hitung($tahun, $bulanNum);

        return view('gudang.rekap_bulanan', compact('rekap', 'bulan'));
    }

    public function rekapBulananExcel(Request $request)
    {
        [$tahun, $bulanNum, $bulan] = $this->parseBulan($request);
        $rekap = app(RekapBulananService::class)->hitung($tahun, $bulanNum);
        $xlsx = app(ExcelExportService::class)->rekapBulanan($rekap);
        $filename = 'rekap-bulanan-rusak-hilang-'.$bulan.'.xlsx';

        return response()->streamDownload(function () use ($xlsx) {
            $xlsx->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}

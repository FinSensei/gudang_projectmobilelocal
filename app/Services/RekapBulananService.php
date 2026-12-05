<?php

namespace App\Services;

use App\Models\DetailAcara;
use App\Models\DetailPengembalian;
use Carbon\Carbon;

class RekapBulananService
{
    /**
     * Hitung rekap bulanan kehilangan & kerusakan barang, dipisah menjadi:
     * - harian: barang reguler (termasuk "sendok kecil" dengan keluar <= 100)
     * - wedding: kategori/nama mengandung "china", atau "sendok kecil" dengan keluar > 100
     */
    public function hitung(int $tahun, int $bulan): array
    {
        $details = DetailPengembalian::with(['barang.kategori', 'acara', 'pengembalian.acara'])
            ->whereHas('pengembalian', function ($q) use ($tahun, $bulan) {
                $q->whereYear('tanggal_pulang', $tahun)
                    ->whereMonth('tanggal_pulang', $bulan);
            })
            ->whereRaw('(jumlah_hilang + jumlah_rusak_berat + jumlah_rusak_ringan) > 0')
            ->get();

        $acaraIds = $details->flatMap(function ($d) {
            if ($d->acara_id) {
                return [$d->acara_id];
            }

            return $d->pengembalian?->acara->pluck('id')->all() ?? [];
        })->unique()->values()->all();

        $keluarPerAcara = [];
        $keluarPerBarang = [];
        if ($acaraIds) {
            DetailAcara::whereIn('acara_id', $acaraIds)->get()->each(function ($da) use (&$keluarPerAcara, &$keluarPerBarang) {
                $qty = (int) $da->jumlah_keluar;
                $keluarPerAcara[$da->acara_id.'-'.$da->barang_id] = ($keluarPerAcara[$da->acara_id.'-'.$da->barang_id] ?? 0) + $qty;
                $keluarPerBarang[$da->barang_id] = ($keluarPerBarang[$da->barang_id] ?? 0) + $qty;
            });
        }

        $buckets = ['harian' => [], 'wedding' => []];

        foreach ($details as $d) {
            if (! $d->barang) {
                continue;
            }
            if ($d->acara && $d->acara->status === 'batal') {
                continue;
            }

            $totalInsiden = (int) $d->jumlah_hilang + (int) $d->jumlah_rusak_berat + (int) $d->jumlah_rusak_ringan;
            if ($totalInsiden <= 0) {
                continue;
            }

            $jumlahKeluar = $d->acara_id
                ? (int) ($keluarPerAcara[$d->acara_id.'-'.$d->barang_id] ?? 0)
                : (int) ($keluarPerBarang[$d->barang_id] ?? 0);

            $kelompok = $this->tentukanKelompok($d->barang, $jumlahKeluar);
            $namaAcara = $d->acara?->nama_acara
                ?? $d->pengembalian?->acara->pluck('nama_acara')->filter()->join(', ')
                ?: 'Acara';

            $bid = (int) $d->barang_id;
            if (! isset($buckets[$kelompok][$bid])) {
                $buckets[$kelompok][$bid] = [
                    'barang_id' => $bid,
                    'nama_barang' => $d->barang->nama_barang,
                    'jumlah' => 0,
                    'catatan' => [],
                ];
            }

            $buckets[$kelompok][$bid]['jumlah'] += $totalInsiden;
            $buckets[$kelompok][$bid]['catatan'][] = $this->formatKeteranganDetail($d, $namaAcara);
        }

        $formatRows = function (array $map): array {
            $rows = array_values(array_map(function ($row) {
                return [
                    'barang_id' => $row['barang_id'],
                    'nama_barang' => $row['nama_barang'],
                    'jumlah' => $row['jumlah'],
                    'kejadian' => count($row['catatan']),
                    'rincian' => $row['catatan'],
                    'keterangan' => implode('; ', $row['catatan']),
                ];
            }, $map));

            usort($rows, function ($a, $b) {
                return $b['jumlah'] <=> $a['jumlah'] ?: strcasecmp($a['nama_barang'], $b['nama_barang']);
            });

            return $rows;
        };

        $harian = $formatRows($buckets['harian']);
        $wedding = $formatRows($buckets['wedding']);

        return [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'label' => Carbon::create($tahun, $bulan, 1)->locale('id')->translatedFormat('F Y'),
            'harian' => $harian,
            'wedding' => $wedding,
            'total_harian' => (int) array_sum(array_column($harian, 'jumlah')),
            'total_wedding' => (int) array_sum(array_column($wedding, 'jumlah')),
        ];
    }

    private function tentukanKelompok($barang, int $jumlahKeluar): string
    {
        $nama = mb_strtolower((string) $barang->nama_barang);
        $kategori = mb_strtolower((string) ($barang->kategori?->nama_kategori ?? ''));

        if (str_contains($kategori, 'china') || str_contains($nama, 'china')) {
            return 'wedding';
        }

        if (str_contains($nama, 'sendok kecil') && $jumlahKeluar > 100) {
            return 'wedding';
        }

        return 'harian';
    }

    private function formatKeteranganDetail(DetailPengembalian $d, string $namaAcara): string
    {
        $parts = [];
        if ($d->jumlah_hilang > 0) {
            $parts[] = 'hilang '.$d->jumlah_hilang;
        }
        if ($d->jumlah_rusak_berat > 0) {
            $parts[] = 'rusak berat '.$d->jumlah_rusak_berat;
        }
        if ($d->jumlah_rusak_ringan > 0) {
            $parts[] = 'rusak ringan '.$d->jumlah_rusak_ringan;
        }

        $teks = $namaAcara.': '.implode(', ', $parts);
        $catatan = trim((string) ($d->keterangan ?? ''));
        if ($catatan !== '') {
            $teks .= ' ('.$catatan.')';
        }

        return $teks;
    }
}

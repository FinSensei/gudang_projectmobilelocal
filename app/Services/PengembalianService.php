<?php

namespace App\Services;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use App\Models\LogAktivitas;
use App\Models\Pengembalian;
use Illuminate\Support\Facades\DB;

class PengembalianService
{
    /**
     * Hitung kehilangan untuk satu gelombang pengembalian.
     *
     * Per barang: keluar = baik + rusak ringan + rusak berat + hilang
     * - baik          -> stok_baik bertambah
     * - rusak ringan  -> stok_rusak_ringan bertambah
     * - rusak berat   -> stok_rusak_berat bertambah
     * - hilang        -> stok_total berkurang
     *
     * Kalau total (baik+ringan+berat) melebihi jumlah keluar, kelebihannya
     * dipotong dari rusak berat dulu, lalu ringan, terakhir baik — supaya
     * laporan tidak pernah mengarang barang.
     */
    public function hitung(Pengembalian $p): array
    {
        $penyesuaian = [];

        DB::transaction(function () use ($p, &$penyesuaian) {
            $p->load(['acara', 'detailPengembalian.barang']);
            $acaraIds = $p->acara->pluck('id')->all();

            // Satu query untuk semua detail_acara (per acara+barang & agregat per barang, hindari N+1)
            $keluarMap = [];
            $keluarPerAcara = [];
            DetailAcara::whereIn('acara_id', $acaraIds)->get()->each(function ($d) use (&$keluarMap, &$keluarPerAcara) {
                $qty = (int) $d->jumlah_keluar;
                $keluarMap[$d->barang_id] = ($keluarMap[$d->barang_id] ?? 0) + $qty;
                $key = $d->acara_id.'-'.$d->barang_id;
                $keluarPerAcara[$key] = ($keluarPerAcara[$key] ?? 0) + $qty;
            });

            foreach ($p->detailPengembalian as $detail) {
                $qtyOut = $detail->acara_id
                    ? (int) ($keluarPerAcara[$detail->acara_id.'-'.$detail->barang_id] ?? 0)
                    : (int) ($keluarMap[$detail->barang_id] ?? 0);

                $baik = (int) $detail->jumlah_kembali;
                $ringan = (int) $detail->jumlah_rusak_ringan;
                $berat = (int) $detail->jumlah_rusak_berat;

                // Tidak boleh lebih banyak dari yang keluar
                $inputAwalKembali = $baik;
                $lebih = ($baik + $ringan + $berat) - $qtyOut;
                $disesuaikan = $lebih > 0;
                if ($lebih > 0) {
                    $potong = min($berat, $lebih);
                    $berat -= $potong;
                    $lebih -= $potong;

                    $potong = min($ringan, $lebih);
                    $ringan -= $potong;
                    $lebih -= $potong;

                    $baik = max(0, $baik - $lebih);
                }

                $hilang = $qtyOut - ($baik + $ringan + $berat);

                $detail->jumlah_kembali = $baik;
                $detail->jumlah_rusak_ringan = $ringan;
                $detail->jumlah_rusak_berat = $berat;
                $detail->jumlah_hilang = $hilang;
                $detail->save();

                if ($disesuaikan) {
                    LogAktivitas::create([
                        'aksi' => 'pengembalian_clamp',
                        'entitas' => 'detail_pengembalian',
                        'keterangan' => "detail #{$detail->id}: input disesuaikan agar tidak melebihi jumlah keluar ({$qtyOut})",
                    ]);

                    $penyesuaian[] = [
                        'barang_id' => $detail->barang_id,
                        'nama_barang' => $detail->barang?->nama_barang ?? ('Barang #'.$detail->barang_id),
                        'input_kembali' => $inputAwalKembali,
                        'dijadikan' => $baik,
                        'qty_out' => $qtyOut,
                    ];
                }

                // Perbarui seluruh kolom stok barang dalam 1 query agar hemat round-trip
                // dan selalu membaca nilai terbaru dari database (hindari lost update).
                //
                // CATATAN: aturan baik/ringan/berat/hilang di blok ini WAJIB sinkron
                // dengan AcaraController::batalkan() dan PengembalianController::undo().
                // Ubah ketiganya bila salah satu berubah.
                if ($baik !== 0 || $ringan !== 0 || $berat !== 0 || $hilang !== 0) {
                    DB::table('barang')->where('id', $detail->barang_id)->update([
                        'stok_baik' => DB::raw('stok_baik + '.(int) $baik),
                        'stok_rusak_ringan' => DB::raw('stok_rusak_ringan + '.(int) $ringan),
                        'stok_rusak_berat' => DB::raw('stok_rusak_berat + '.(int) $berat),
                        'stok_total' => DB::raw('stok_total - '.(int) $hilang),
                    ]);
                }
            }

            Acara::whereIn('id', $acaraIds)->update(['status' => 'selesai']);
        });

        return $penyesuaian;
    }
}

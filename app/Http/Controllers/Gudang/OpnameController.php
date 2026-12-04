<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\LogAktivitas;
use App\Models\Opname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OpnameController extends Controller
{
    public function form()
    {
        $barang = Barang::orderBy('nama_barang')->get();

        return view('gudang.opname', compact('barang'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'nullable|date',
            'catatan' => 'nullable|string|max:255',
            'fisik' => 'required|array',
            'fisik.*' => 'nullable|integer|min:0',
        ]);

        $adjust = [];
        DB::transaction(function () use ($data, &$adjust) {
            $op = Opname::create([
                'tanggal' => $data['tanggal'] ?? now()->toDateString(),
                'dicatat_oleh' => auth()->user()->name ?? 'operator',
                'catatan' => $data['catatan'] ?? null,
            ]);

            foreach ($data['fisik'] as $bid => $fisik) {
                if ($fisik === null || $fisik === '') {
                    continue;
                }
                $fisik = (int) $fisik;

                $b = Barang::whereKey($bid)->lockForUpdate()->first();
                if (! $b) {
                    continue;
                }
                // stok_baik sudah NET terhadap barang yang keluar ke acara aktif
                // (CheckoutService::konfirmasi menguranginya saat konfirmasi), jadi
                // opname cukup membandingkan fisik dengan stok_baik apa adanya.
                $sistem = (int) $b->stok_baik;
                $selisih = $fisik - $sistem;

                if ($selisih === 0) {
                    continue;
                }

                $op->detail()->create([
                    'barang_id' => $b->id,
                    'stok_sistem' => $sistem,
                    'stok_fisik' => $fisik,
                    'selisih' => $selisih,
                ]);

                // Sesuaikan stok baik sebesar selisih (tidak menimpa secara buta).
                // stok_total disesuaikan sebesar selisih juga.
                $b->stok_baik = max(0, $sistem + $selisih);
                $b->stok_total = max(0, (int) $b->stok_total + $selisih);
                $b->save();

                $adjust[] = "{$b->nama_barang}: {$sistem} ke {$fisik}";
            }

            LogAktivitas::create(['aksi' => 'opname', 'entitas' => 'opname', 'keterangan' => 'opname #'.$op->id]);
        });

        $msg = $adjust
            ? 'Opname disimpan. '.implode('; ', $adjust)
            : 'Opname disimpan (tidak ada selisih).';

        return redirect('/opname')->with('ok', $msg);
    }
}

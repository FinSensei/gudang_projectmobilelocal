<?php

namespace Tests\Feature\Pengembalian;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use Tests\TestCase;

class PengembalianCompositeKeyIntegerTest extends TestCase
{
    public function test_key_komposit_hilang_20_tidak_error_integer(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Sendok', 'satuan' => 'pcs', 'kode_qr' => 'CK'.uniqid(),
            'stok_total' => 100, 'stok_baik' => 80,
            'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a = Acara::create([
            'nama_acara' => 'Acara Komposit', 'tanggal' => '2025-06-10',
            'status' => 'aktif', 'penanggung_jawab' => 'Petugas',
        ]);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 100]);

        $key = $a->id.'-'.$b->id; // bentuk input asli: hilang[<acara>-<barang>]

        $this->post('/pengembalian/preview', [
            'acara_ids' => [$a->id],
            'rusak_ringan' => [$key => 0],
            'rusak_berat' => [$key => 0],
            'hilang' => [$key => 20],
        ])->assertSessionHasNoErrors();
    }

    public function test_field_kosong_tidak_error_integer(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Piring', 'satuan' => 'pcs', 'kode_qr' => 'KP'.uniqid(),
            'stok_total' => 100, 'stok_baik' => 80,
            'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a = Acara::create([
            'nama_acara' => 'Acara Kosong', 'tanggal' => '2025-06-10',
            'status' => 'aktif', 'penanggung_jawab' => 'Petugas',
        ]);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 100]);

        $key = $a->id.'-'.$b->id;

        // Field dikosongkan pengguna -> string kosong, harus diperlakukan 0
        $this->post('/pengembalian/preview', [
            'acara_ids' => [$a->id],
            'rusak_ringan' => [$key => ''],
            'rusak_berat' => [$key => ''],
            'hilang' => [$key => ''],
        ])->assertSessionHasNoErrors();
    }
}
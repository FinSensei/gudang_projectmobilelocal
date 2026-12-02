<?php

namespace Tests\Feature\Pengembalian;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use Tests\TestCase;

/**
 * BUG: Jika 2 acara punya barang yang SAMA (mis. sendok), mengklik barang
 * di acara ke-2 membuka detail milik acara ke-1.
 *
 * Penyebab: retur-body memakai id="retur-body-<barang_id>" sehingga kedua
 * acara menghasilkan id yang identik; getElementById selalu mengembalikan
 * elemen pertama.
 *
 * Perbaikan: id retur-body harus unik per (acara, barang).
 * Tes ini menjaga agar id tidak bentrok lagi.
 */
class PengembalianCollapseDuplikatTest extends TestCase
{
    private function makeBarang(string $kode): Barang
    {
        return Barang::create([
            'nama_barang' => 'Sendok', 'satuan' => 'pcs', 'kode_qr' => $kode,
            'stok_total' => 100, 'stok_baik' => 100,
            'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
    }

    private function makeAcara(string $nama): Acara
    {
        return Acara::create([
            'nama_acara' => $nama, 'tanggal' => '2026-06-10', 'status' => 'aktif',
            'penanggung_jawab' => 'P',
        ]);
    }

    public function test_id_retur_body_unik_saat_barang_sama_di_dua_acara(): void
    {
        $b = $this->makeBarang('DUPCOL1');
        $a1 = $this->makeAcara('Acara 1');
        $a2 = $this->makeAcara('Acara 2');
        DetailAcara::create(['acara_id' => $a1->id, 'barang_id' => $b->id, 'jumlah_keluar' => 50]);
        DetailAcara::create(['acara_id' => $a2->id, 'barang_id' => $b->id, 'jumlah_keluar' => 50]);

        $html = $this->get('/pengembalian')->assertOk()->getContent();

        // Kumpulkan semua id retur-body-...
        preg_match_all('/id="(retur-body-[^"]+)"/', $html, $m);
        $ids = $m[1];

        $this->assertCount(2, $ids, 'Harus ada 2 panel retur-body (satu per acara)');
        $this->assertCount(2, array_unique($ids), 'id retur-body harus unik; kalau sama, klik acara 2 membuka acara 1. IDs: ' . implode(', ', $ids));
    }

    public function test_onclick_retur_tidak_bergantung_pada_barang_id_saja(): void
    {
        $b = $this->makeBarang('DUPCOL2');
        $a1 = $this->makeAcara('Acara 1');
        $a2 = $this->makeAcara('Acara 2');
        DetailAcara::create(['acara_id' => $a1->id, 'barang_id' => $b->id, 'jumlah_keluar' => 50]);
        DetailAcara::create(['acara_id' => $a2->id, 'barang_id' => $b->id, 'jumlah_keluar' => 50]);

        $html = $this->get('/pengembalian')->assertOk()->getContent();

        // Setiap baris harus punya penanda (data-retur) unik, sehingga
        // JS bisa men-toggle panel baris yang benar tanpa getElementById global.
        preg_match_all('/data-retur="([^"]+)"/', $html, $m);
        $keys = $m[1];

        $this->assertCount(2, $keys, 'Tiap baris butuh data-retur (kunci unik per acara+barang)');
        $this->assertCount(2, array_unique($keys), 'data-retur harus unik per baris. Keys: ' . implode(', ', $keys));
    }
}

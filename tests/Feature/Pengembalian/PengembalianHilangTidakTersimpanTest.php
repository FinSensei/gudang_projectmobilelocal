<?php

namespace Tests\Feature\Pengembalian;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use App\Models\DetailPengembalian;
use Tests\TestCase;

/**
 * RED: Masalah input kembali - hilang, rusak ringan, berat, keterangan tidak tersimpan
 * Saat input baik 100, hilang 20 -> baik masih 100, hilang 0 (tidak tersimpan)
 */
class PengembalianHilangTidakTersimpanTest extends TestCase
{
    public function test_kembali_dengan_hilang_20_stok_berkurang_20(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Sendok', 'satuan' => 'pcs', 'kode_qr' => 'BUG1',
            'stok_total' => 100, 'stok_baik' => 0,
            'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a = Acara::create([
            'nama_acara' => 'Acara', 'tanggal' => '2026-06-10', 'status' => 'aktif',
            'penanggung_jawab' => 'P',
        ]);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 100]);

        $this->post('/pengembalian', [
            'acara_ids' => [$a->id],
            'tanggal' => '2026-06-11',
            'rusak_ringan' => [$b->id => 0],
            'rusak_berat' => [$b->id => 0],
            'hilang' => [$b->id => 20],
            'kembali' => [$b->id => 100],
            'keterangan' => [$b->id => 'test keterangan'],
        ])->assertRedirect();

        $b->refresh();
        $this->assertSame(80, (int) $b->stok_baik, 'stok_baik harus 80 (0 + 80 kembali)');
        $this->assertSame(80, (int) $b->stok_total, 'stok_total harus 80 (100 - 20 hilang)');

        $detail = DetailPengembalian::where('barang_id', $b->id)->first();
        $this->assertNotNull($detail, 'detail pengembalian harus ada');
        $this->assertSame(20, (int) $detail->jumlah_hilang, 'jumlah_hilang harus 20');
        $this->assertSame(80, (int) $detail->jumlah_kembali, 'jumlah_kembali harus 80');
        $this->assertSame('test keterangan', $detail->keterangan, 'keterangan harus tersimpan');
    }

    public function test_kembali_dengan_rusak_ringan_20_stok_berkurang_20(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Sendok', 'satuan' => 'pcs', 'kode_qr' => 'BUG2',
            'stok_total' => 100, 'stok_baik' => 0,
            'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a = Acara::create([
            'nama_acara' => 'Acara', 'tanggal' => '2026-06-10', 'status' => 'aktif',
            'penanggung_jawab' => 'P',
        ]);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 100]);

        $this->post('/pengembalian', [
            'acara_ids' => [$a->id],
            'tanggal' => '2026-06-11',
            'rusak_ringan' => [$b->id => 20],
            'rusak_berat' => [$b->id => 0],
            'hilang' => [$b->id => 0],
            'kembali' => [$b->id => 100],
        ])->assertRedirect();

        $b->refresh();
        $this->assertSame(80, (int) $b->stok_baik, 'stok_baik harus 80');
        $this->assertSame(20, (int) $b->stok_rusak_ringan, 'stok_rusak_ringan harus 20');

        $detail = DetailPengembalian::where('barang_id', $b->id)->first();
        $this->assertNotNull($detail);
        $this->assertSame(20, (int) $detail->jumlah_rusak_ringan, 'jumlah_rusak_ringan harus 20');
    }

    public function test_kembali_dengan_rusak_berat_20_stok_berkurang_20(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Sendok', 'satuan' => 'pcs', 'kode_qr' => 'BUG3',
            'stok_total' => 100, 'stok_baik' => 0,
            'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a = Acara::create([
            'nama_acara' => 'Acara', 'tanggal' => '2026-06-10', 'status' => 'aktif',
            'penanggung_jawab' => 'P',
        ]);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 100]);

        $this->post('/pengembalian', [
            'acara_ids' => [$a->id],
            'tanggal' => '2026-06-11',
            'rusak_ringan' => [$b->id => 0],
            'rusak_berat' => [$b->id => 20],
            'hilang' => [$b->id => 0],
            'kembali' => [$b->id => 100],
        ])->assertRedirect();

        $b->refresh();
        $this->assertSame(80, (int) $b->stok_baik, 'stok_baik harus 80');
        $this->assertSame(20, (int) $b->stok_rusak_berat, 'stok_rusak_berat harus 20');

        $detail = DetailPengembalian::where('barang_id', $b->id)->first();
        $this->assertNotNull($detail);
        $this->assertSame(20, (int) $detail->jumlah_rusak_berat, 'jumlah_rusak_berat harus 20');
    }
}

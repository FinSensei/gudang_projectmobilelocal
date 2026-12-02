<?php

namespace Tests\Feature\Pengembalian;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use App\Models\DetailPengembalian;
use Tests\TestCase;

/**
 * Form pengembalian mengirim kunci "acara_id-barang_id" (agar tidak bentrok
 * saat barang sama ada di 2 acara). Controller harus tetap menjumlahkan
 * per barang, bukan Mengabaikan nilai karena kunci tidak cocok.
 */
class PengembalianCompositeKeyTest extends TestCase
{
    private function siapkan(): array
    {
        $b = Barang::create([
            'nama_barang' => 'Sendok', 'satuan' => 'pcs', 'kode_qr' => 'CK1',
            'stok_total' => 100, 'stok_baik' => 0,
            'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a1 = Acara::create(['nama_acara' => 'Acara 1', 'tanggal' => '2026-06-10', 'status' => 'aktif', 'penanggung_jawab' => 'P']);
        $a2 = Acara::create(['nama_acara' => 'Acara 2', 'tanggal' => '2026-06-11', 'status' => 'aktif', 'penanggung_jawab' => 'P']);
        DetailAcara::create(['acara_id' => $a1->id, 'barang_id' => $b->id, 'jumlah_keluar' => 50]);
        DetailAcara::create(['acara_id' => $a2->id, 'barang_id' => $b->id, 'jumlah_keluar' => 50]);

        return [$b, $a1, $a2];
    }

    public function test_satu_acara_kunci_composite_tersimpan(): void
    {
        [$b, $a1] = $this->siapkan();
        // hanya acara 1 dipilih
        $this->post('/pengembalian', [
            'acara_ids' => [$a1->id],
            'tanggal' => '2026-06-12',
            'rusak_ringan' => [$a1->id . '-' . $b->id => 20],
            'rusak_berat' => [$a1->id . '-' . $b->id => 0],
            'hilang' => [$a1->id . '-' . $b->id => 0],
        ])->assertRedirect();

        $b->refresh();
        $detail = DetailPengembalian::where('barang_id', $b->id)->latest('id')->first();
        $this->assertNotNull($detail);
        $this->assertSame(20, (int) $detail->jumlah_rusak_ringan, 'rusak ringan dari kunci composite harus tersimpan (bukan 0)');
        $this->assertSame(30, (int) $detail->jumlah_kembali, 'keluar 50 - rusak 20 = 30');
    }

    public function test_dua_acara_barang_sama_dijumlah_per_barang(): void
    {
        [$b, $a1, $a2] = $this->siapkan();
        $k1 = $a1->id . '-' . $b->id;
        $k2 = $a2->id . '-' . $b->id;

        $this->post('/pengembalian', [
            'acara_ids' => [$a1->id, $a2->id],
            'tanggal' => '2026-06-12',
            'rusak_ringan' => [$k1 => 20, $k2 => 0],
            'rusak_berat' => [$k1 => 0, $k2 => 0],
            'hilang' => [$k1 => 0, $k2 => 10],
            'keterangan' => [$k1 => 'gagang patah'],
        ])->assertRedirect();

        $b->refresh();
        // total keluar 100; ringan 20; hilang 10 -> baik 70
        $this->assertSame(70, (int) $b->stok_baik, 'stok_baik harus 70 (100 - 20 - 10), sekarang=' . $b->stok_baik);
        $this->assertSame(20, (int) $b->stok_rusak_ringan, 'stok_rusak_ringan harus 20');
        $this->assertSame(90, (int) $b->stok_total, 'stok_total berkurang 10 karena hilang');

        $details = DetailPengembalian::where('barang_id', $b->id)->get();
        $this->assertCount(2, $details, 'harus 2 detail (satu per acara)');
        $this->assertSame(20, (int) $details->sum('jumlah_rusak_ringan'));
        $this->assertSame(10, (int) $details->sum('jumlah_hilang'));
        $this->assertTrue($details->contains(fn ($d) => $d->acara_id == $a1->id), 'acara 1 tercatat di detail');
        $this->assertTrue($details->contains(fn ($d) => $d->acara_id == $a2->id), 'acara 2 tercatat di detail');
        $ketRow = $details->firstWhere('jumlah_rusak_ringan', 20);
        $this->assertNotNull($ketRow);
        $this->assertSame('gagang patah', $ketRow->keterangan);
    }
}

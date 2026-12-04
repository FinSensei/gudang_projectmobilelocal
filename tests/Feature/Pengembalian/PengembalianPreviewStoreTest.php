<?php

namespace Tests\Feature\Pengembalian;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use App\Models\DetailPengembalian;
use App\Services\PengembalianService;
use Mockery;
use Tests\TestCase;

class PengembalianPreviewStoreTest extends TestCase
{
    public function test_preview_ke_store_multi_acara_tidak_menduplikasi_rusak_atau_hilang(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Sendok', 'satuan' => 'pcs', 'kode_qr' => 'PV1',
            'stok_total' => 100, 'stok_baik' => 0,
            'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a1 = Acara::create(['nama_acara' => 'Acara 1', 'tanggal' => '2026-06-10', 'status' => 'aktif', 'penanggung_jawab' => 'P']);
        $a2 = Acara::create(['nama_acara' => 'Acara 2', 'tanggal' => '2026-06-11', 'status' => 'aktif', 'penanggung_jawab' => 'P']);
        DetailAcara::create(['acara_id' => $a1->id, 'barang_id' => $b->id, 'jumlah_keluar' => 50]);
        DetailAcara::create(['acara_id' => $a2->id, 'barang_id' => $b->id, 'jumlah_keluar' => 50]);

        $k1 = $a1->id.'-'.$b->id;
        $k2 = $a2->id.'-'.$b->id;

        $review = $this->post('/pengembalian/preview', [
            'acara_ids' => [$a1->id, $a2->id],
            'rusak_ringan' => [$k1 => 20, $k2 => 0],
            'rusak_berat' => [$k1 => 0, $k2 => 0],
            'hilang' => [$k1 => 0, $k2 => 10],
            'keterangan' => [$k1 => 'gagang patah', $k2 => ''],
        ]);

        $review->assertOk()
            ->assertSee('name="rusak_ringan['.$k1.']"', false)
            ->assertSee('name="hilang['.$k2.']"', false);

        // Kirim ulang nilai persis seperti yang dirender halaman review
        $this->post('/pengembalian', [
            'acara_ids' => [$a1->id, $a2->id],
            'kembali' => [$k1 => 30, $k2 => 40],
            'rusak_ringan' => [$k1 => 20, $k2 => 0],
            'rusak_berat' => [$k1 => 0, $k2 => 0],
            'hilang' => [$k1 => 0, $k2 => 10],
            'keterangan' => [$k1 => 'gagang patah', $k2 => ''],
        ])->assertRedirect('/');

        $b->refresh();
        $this->assertSame(70, (int) $b->stok_baik);
        $this->assertSame(20, (int) $b->stok_rusak_ringan);
        $this->assertSame(90, (int) $b->stok_total);

        $d1 = DetailPengembalian::where('acara_id', $a1->id)->where('barang_id', $b->id)->first();
        $d2 = DetailPengembalian::where('acara_id', $a2->id)->where('barang_id', $b->id)->first();
        $this->assertSame(20, (int) $d1->jumlah_rusak_ringan);
        $this->assertSame(0, (int) $d1->jumlah_hilang);
        $this->assertSame('gagang patah', $d1->keterangan);
        $this->assertSame(0, (int) $d2->jumlah_rusak_ringan);
        $this->assertSame(10, (int) $d2->jumlah_hilang);
        $this->assertNull($d2->keterangan);
    }

    public function test_input_komposit_melebihi_keluar_satu_acara_ditolak(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Sendok', 'satuan' => 'pcs', 'kode_qr' => 'PV2',
            'stok_total' => 100, 'stok_baik' => 0,
            'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a1 = Acara::create(['nama_acara' => 'Acara 1', 'tanggal' => '2026-06-10', 'status' => 'aktif', 'penanggung_jawab' => 'P']);
        $a2 = Acara::create(['nama_acara' => 'Acara 2', 'tanggal' => '2026-06-11', 'status' => 'aktif', 'penanggung_jawab' => 'P']);
        DetailAcara::create(['acara_id' => $a1->id, 'barang_id' => $b->id, 'jumlah_keluar' => 10]);
        DetailAcara::create(['acara_id' => $a2->id, 'barang_id' => $b->id, 'jumlah_keluar' => 50]);

        $k1 = $a1->id.'-'.$b->id;
        $k2 = $a2->id.'-'.$b->id;

        $this->post('/pengembalian/preview', [
            'acara_ids' => [$a1->id, $a2->id],
            'rusak_ringan' => [$k1 => 15, $k2 => 0],
        ])->assertSessionHasErrors('rusak_ringan');
    }

    public function test_peringatan_penyesuaian_dari_service_tampil_di_pesan_sukses(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Sendok', 'satuan' => 'pcs', 'kode_qr' => 'PV3',
            'stok_total' => 10, 'stok_baik' => 0,
            'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a = Acara::create(['nama_acara' => 'Acara 1', 'tanggal' => '2026-06-10', 'status' => 'aktif', 'penanggung_jawab' => 'P']);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 10]);

        $mock = Mockery::mock(PengembalianService::class);
        $mock->shouldReceive('hitung')->once()->andReturn([[
            'barang_id' => $b->id,
            'nama_barang' => 'Sendok',
            'input_kembali' => 15,
            'dijadikan' => 10,
            'qty_out' => 10,
        ]]);
        $this->app->instance(PengembalianService::class, $mock);

        $res = $this->post('/pengembalian', [
            'acara_ids' => [$a->id],
            'rusak_ringan' => [$a->id.'-'.$b->id => 0],
        ])->assertRedirect('/');

        $ok = session('ok');
        $this->assertIsString($ok);
        $this->assertStringContainsString('Perhatian:', $ok);
        $this->assertStringContainsString('Sendok: Anda isi kembali 15, tapi yang keluar cuma 10. Kami ubah jadi 10.', $ok);
    }

    public function test_get_preview_redirect_ke_pengembalian_bukan_405(): void
    {
        $this->get('/pengembalian/preview')->assertRedirect('/pengembalian');
    }

    public function test_error_saat_simpan_dari_halaman_preview_redirect_ke_pengembalian(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Sendok', 'satuan' => 'pcs', 'kode_qr' => 'PV4',
            'stok_total' => 10, 'stok_baik' => 10,
            'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a = Acara::create(['nama_acara' => 'Acara Selesai', 'tanggal' => '2026-06-10', 'status' => 'selesai', 'penanggung_jawab' => 'P']);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 10]);

        $this->from('/pengembalian/preview')
            ->post('/pengembalian', ['acara_ids' => [$a->id]])
            ->assertRedirect('/pengembalian')
            ->assertSessionHasErrors('acara_ids');
    }
}

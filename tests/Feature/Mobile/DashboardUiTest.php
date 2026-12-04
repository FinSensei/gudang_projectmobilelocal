<?php

namespace Tests\Feature\Mobile;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use Tests\TestCase;

class DashboardUiTest extends TestCase
{
    public function test_beranda_punya_ikon_pada_kartu_informasi_dan_ringkasan_2x2(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Sendok', 'satuan' => 'pcs', 'kode_qr' => 'DB1',
            'stok_total' => 20, 'stok_baik' => 15, 'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a = Acara::create([
            'nama_acara' => 'Acara Uji', 'tanggal' => '2026-06-10', 'status' => 'aktif', 'penanggung_jawab' => 'Budi',
        ]);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 5]);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('dash-stats', $html);
        $this->assertStringContainsString('dash-quick', $html);
        $this->assertStringContainsString('dash-ic', $html);
        $this->assertStringContainsString('Ringkasan', $html);
        $this->assertStringContainsString('Perlu perhatian', $html);
        $this->assertStringContainsString('Tren pemakaian', $html);
        $this->assertStringContainsString('Acara aktif', $html);
        $this->assertStringContainsString('Stok barang', $html);
    }

    public function test_beranda_pakai_class_angka_bukan_num_dan_aksi_barang_tersusun_rapi(): void
    {
        Barang::create([
            'nama_barang' => 'Gelas', 'satuan' => 'pcs', 'kode_qr' => 'DB2',
            'stok_total' => 30, 'stok_baik' => 30, 'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('class="num ', $html);
        $this->assertStringContainsString('barang-top', $html);
        $this->assertStringContainsString('barang-actions', $html);
        $this->assertStringContainsString('dash-scroll', $html);
    }
}

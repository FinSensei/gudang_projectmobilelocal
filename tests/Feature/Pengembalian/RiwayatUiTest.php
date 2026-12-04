<?php

namespace Tests\Feature\Pengembalian;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use App\Models\DetailPengembalian;
use App\Models\Pengembalian;
use Tests\TestCase;

class RiwayatUiTest extends TestCase
{
    public function test_riwayat_menampilkan_nama_acara_menonjol_dan_pj(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Tenda Pesta', 'satuan' => 'unit', 'kode_qr' => 'RW1',
            'stok_total' => 20, 'stok_baik' => 20, 'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a = Acara::create([
            'nama_acara' => 'Festival Musik Nusantara',
            'tanggal' => '2026-05-10',
            'status' => 'selesai',
            'penanggung_jawab' => 'Rina',
        ]);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 10]);

        $p = Pengembalian::create(['tanggal_pulang' => '2026-05-12', 'dicatat_oleh' => 'Admin']);
        $p->acara()->attach($a->id);
        DetailPengembalian::create([
            'pengembalian_id' => $p->id, 'acara_id' => $a->id, 'barang_id' => $b->id,
            'jumlah_kembali' => 10, 'jumlah_rusak_ringan' => 0, 'jumlah_rusak_berat' => 0, 'jumlah_hilang' => 0,
        ]);

        $html = $this->get('/riwayat')->assertOk()->getContent();

        $this->assertStringContainsString('riwayat-acara-title', $html);
        $this->assertStringContainsString('Festival Musik Nusantara', $html);
        $this->assertStringContainsString('PJ: Rina', $html);
        $this->assertStringContainsString('riwayat-mobile-list', $html);
        $this->assertStringContainsString('riwayat-table', $html);
    }

    public function test_riwayat_menampilkan_badge_hilang_jika_ada_barang_hilang(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Kursi Lipat', 'satuan' => 'pcs', 'kode_qr' => 'RW2',
            'stok_total' => 47, 'stok_baik' => 47, 'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a = Acara::create([
            'nama_acara' => 'Seminar Kota',
            'tanggal' => '2026-05-11',
            'status' => 'selesai',
            'penanggung_jawab' => 'Budi',
        ]);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 20]);

        $p = Pengembalian::create(['tanggal_pulang' => '2026-05-12', 'dicatat_oleh' => 'Admin']);
        $p->acara()->attach($a->id);
        DetailPengembalian::create([
            'pengembalian_id' => $p->id, 'acara_id' => $a->id, 'barang_id' => $b->id,
            'jumlah_kembali' => 17, 'jumlah_rusak_ringan' => 0, 'jumlah_rusak_berat' => 0, 'jumlah_hilang' => 3,
        ]);

        $html = $this->get('/riwayat')->assertOk()->getContent();

        $this->assertStringContainsString('hilang 3', $html);
    }

    public function test_riwayat_detail_menampilkan_nama_acara_menonjol_dan_rincian_mobile(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Meja Lipat', 'satuan' => 'pcs', 'kode_qr' => 'RW3',
            'stok_total' => 15, 'stok_baik' => 15, 'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a = Acara::create([
            'nama_acara' => 'Pernikahan Agung',
            'tanggal' => '2026-05-15',
            'status' => 'selesai',
            'penanggung_jawab' => 'Sari',
        ]);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 8]);

        $p = Pengembalian::create(['tanggal_pulang' => '2026-05-16', 'dicatat_oleh' => 'Admin']);
        $p->acara()->attach($a->id);
        DetailPengembalian::create([
            'pengembalian_id' => $p->id, 'acara_id' => $a->id, 'barang_id' => $b->id,
            'jumlah_kembali' => 8, 'jumlah_rusak_ringan' => 0, 'jumlah_rusak_berat' => 0, 'jumlah_hilang' => 0,
        ]);

        $html = $this->get("/riwayat/{$p->id}")->assertOk()->getContent();

        $this->assertStringContainsString('Detail pengembalian', $html);
        $this->assertStringContainsString('riwayat-acara-title', $html);
        $this->assertStringContainsString('Pernikahan Agung', $html);
        $this->assertStringContainsString('PJ: Sari', $html);
        $this->assertStringContainsString('riwayat-mobile-list', $html);
        $this->assertStringContainsString('riwayat-table', $html);
    }

    public function test_riwayat_menampilkan_ringkasan_kembali_dan_hilang(): void
    {
        $html = $this->get('/riwayat')->assertOk()->getContent();

        $this->assertStringContainsString('Unit kembali', $html);
        $this->assertStringContainsString('Unit hilang', $html);
    }

    public function test_riwayat_list_barang_mobile_tercollapse_di_awal(): void
    {
        $b1 = Barang::create([
            'nama_barang' => 'Tenda Pesta', 'satuan' => 'unit', 'kode_qr' => 'RWC1',
            'stok_total' => 20, 'stok_baik' => 20, 'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $b2 = Barang::create([
            'nama_barang' => 'Kursi Lipat', 'satuan' => 'pcs', 'kode_qr' => 'RWC2',
            'stok_total' => 50, 'stok_baik' => 50, 'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $a = Acara::create([
            'nama_acara' => 'Acara Collapse', 'tanggal' => '2026-05-20',
            'status' => 'selesai', 'penanggung_jawab' => 'Dina',
        ]);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b1->id, 'jumlah_keluar' => 5]);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b2->id, 'jumlah_keluar' => 10]);

        $p = Pengembalian::create(['tanggal_pulang' => '2026-05-21', 'dicatat_oleh' => 'Admin']);
        $p->acara()->attach($a->id);
        DetailPengembalian::create([
            'pengembalian_id' => $p->id, 'acara_id' => $a->id, 'barang_id' => $b1->id,
            'jumlah_kembali' => 5, 'jumlah_rusak_ringan' => 0, 'jumlah_rusak_berat' => 0, 'jumlah_hilang' => 0,
        ]);
        DetailPengembalian::create([
            'pengembalian_id' => $p->id, 'acara_id' => $a->id, 'barang_id' => $b2->id,
            'jumlah_kembali' => 10, 'jumlah_rusak_ringan' => 0, 'jumlah_rusak_berat' => 0, 'jumlah_hilang' => 0,
        ]);

        $html = $this->get('/riwayat')->assertOk()->getContent();

        $this->assertStringContainsString('<details class="riwayat-mobile-collapse">', $html);
        $this->assertStringNotContainsString('<details class="riwayat-mobile-collapse" open', $html);
        $this->assertStringContainsString('Daftar barang (2 item', $html);
    }
}

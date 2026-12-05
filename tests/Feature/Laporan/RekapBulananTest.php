<?php

namespace Tests\Feature\Laporan;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use App\Models\DetailPengembalian;
use App\Models\Kategori;
use App\Models\Pengembalian;
use App\Services\RekapBulananService;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class RekapBulananTest extends TestCase
{
    private function catatKembali(
        Barang $barang,
        string $namaAcara,
        string $tanggalPulang,
        int $keluar,
        int $hilang = 0,
        int $berat = 0,
        int $ringan = 0,
        ?string $keterangan = null,
        string $statusAcara = 'selesai'
    ): Pengembalian {
        $a = Acara::create([
            'nama_acara' => $namaAcara,
            'tanggal' => $tanggalPulang,
            'status' => $statusAcara,
            'penanggung_jawab' => 'PJ',
        ]);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $barang->id, 'jumlah_keluar' => $keluar]);

        $p = Pengembalian::create(['tanggal_pulang' => $tanggalPulang, 'dicatat_oleh' => 'Admin']);
        $p->acara()->attach($a->id);

        DetailPengembalian::create([
            'pengembalian_id' => $p->id,
            'acara_id' => $a->id,
            'barang_id' => $barang->id,
            'jumlah_kembali' => max(0, $keluar - $hilang - $berat - $ringan),
            'jumlah_rusak_ringan' => $ringan,
            'jumlah_rusak_berat' => $berat,
            'jumlah_hilang' => $hilang,
            'keterangan' => $keterangan,
        ]);

        return $p;
    }

    public function test_halaman_rekap_bulanan_dapat_diakses_dan_punya_ui_pc_dan_mobile(): void
    {
        $html = $this->get('/laporan/bulanan?bulan=2026-06')->assertOk()->getContent();

        $this->assertStringContainsString('Rekap bulanan', $html);
        $this->assertStringContainsString('LAPORAN KEHILANGAN DAN KERUSAKAN BARANG HARIAN', $html);
        $this->assertStringContainsString('LAPORAN KEHILANGAN DAN KERUSAKAN BARANG WEDDING (CHINA)', $html);
        $this->assertStringContainsString('rekap-tabs', $html);
        $this->assertStringContainsString('rekap-grid', $html);
        $this->assertStringContainsString('rekap-mobile-list', $html);
        $this->assertStringContainsString('/laporan/bulanan/excel?bulan=2026-06', $html);
    }

    public function test_klasifikasi_china_lewat_kategori_atau_nama_barang_masuk_wedding(): void
    {
        $katChina = Kategori::create(['nama_kategori' => 'Peralatan China']);
        $katBiasa = Kategori::create(['nama_kategori' => 'Perlengkapan']);

        $piring = Barang::create([
            'nama_barang' => 'Piring Makan', 'kategori_id' => $katChina->id,
            'satuan' => 'pcs', 'kode_qr' => 'RB1', 'stok_total' => 50, 'stok_baik' => 48,
        ]);
        $gelasChina = Barang::create([
            'nama_barang' => 'Gelas China', 'kategori_id' => null,
            'satuan' => 'pcs', 'kode_qr' => 'RB2', 'stok_total' => 50, 'stok_baik' => 49,
        ]);
        $tenda = Barang::create([
            'nama_barang' => 'Tenda Lipat', 'kategori_id' => $katBiasa->id,
            'satuan' => 'unit', 'kode_qr' => 'RB3', 'stok_total' => 10, 'stok_baik' => 7,
        ]);

        $this->catatKembali($piring, 'Wedding A', '2026-06-05', 30, hilang: 2, keterangan: 'pecah');
        $this->catatKembali($gelasChina, 'Wedding B', '2026-06-10', 20, berat: 1, keterangan: 'retak');
        $this->catatKembali($tenda, 'Acara Kantor', '2026-06-12', 5, ringan: 3, keterangan: 'robek');

        $rekap = app(RekapBulananService::class)->hitung(2026, 6);

        $this->assertCount(1, $rekap['harian']);
        $this->assertSame('Tenda Lipat', $rekap['harian'][0]['nama_barang']);
        $this->assertSame(3, $rekap['harian'][0]['jumlah']);

        $this->assertCount(2, $rekap['wedding']);
        $weddingNames = array_column($rekap['wedding'], 'nama_barang');
        $this->assertContains('Piring Makan', $weddingNames);
        $this->assertContains('Gelas China', $weddingNames);
    }

    public function test_aturan_khusus_sendok_kecil_batas_100_berdasarkan_jumlah_keluar(): void
    {
        $sendokKecil = Barang::create([
            'nama_barang' => 'Sendok Kecil', 'satuan' => 'pcs', 'kode_qr' => 'SK1',
            'stok_total' => 500, 'stok_baik' => 489,
        ]);

        // Keluar tepat 100 (<= 100) -> HARIAN
        $this->catatKembali($sendokKecil, 'Syukuran Harian', '2026-06-03', 100, hilang: 4);
        // Keluar 101 (> 100) -> WEDDING (CHINA)
        $this->catatKembali($sendokKecil, 'Resepsi Besar', '2026-06-15', 101, hilang: 2, berat: 5, keterangan: 'bengkok');

        $rekap = app(RekapBulananService::class)->hitung(2026, 6);

        $this->assertCount(1, $rekap['harian']);
        $this->assertSame('Sendok Kecil', $rekap['harian'][0]['nama_barang']);
        $this->assertSame(4, $rekap['harian'][0]['jumlah']);
        $this->assertStringContainsString('Syukuran Harian', $rekap['harian'][0]['keterangan']);

        $this->assertCount(1, $rekap['wedding']);
        $this->assertSame('Sendok Kecil', $rekap['wedding'][0]['nama_barang']);
        $this->assertSame(7, $rekap['wedding'][0]['jumlah']);
        $this->assertStringContainsString('Resepsi Besar', $rekap['wedding'][0]['keterangan']);
        $this->assertStringContainsString('bengkok', $rekap['wedding'][0]['keterangan']);
    }

    public function test_agregasi_lintas_acara_dan_abaikan_undo_serta_bulan_lain(): void
    {
        $gelas = Barang::create([
            'nama_barang' => 'Gelas Kaca', 'satuan' => 'pcs', 'kode_qr' => 'GK1',
            'stok_total' => 100, 'stok_baik' => 95,
        ]);

        $this->catatKembali($gelas, 'Acara Juni 1', '2026-06-02', 20, hilang: 2);
        $this->catatKembali($gelas, 'Acara Juni 2', '2026-06-20', 20, berat: 3, keterangan: 'pecah');
        // Kembali 100% baik -> tidak muncul
        $this->catatKembali($gelas, 'Acara Aman', '2026-06-21', 10, hilang: 0, berat: 0, ringan: 0);
        // Bulan lain -> tidak masuk Juni
        $this->catatKembali($gelas, 'Acara Mei', '2026-05-25', 20, hilang: 9);
        // Di-undo (soft delete) -> tidak masuk
        $undo = $this->catatKembali($gelas, 'Acara Undo', '2026-06-22', 20, hilang: 8);
        $undo->delete();

        $rekap = app(RekapBulananService::class)->hitung(2026, 6);

        $this->assertCount(1, $rekap['harian']);
        $this->assertSame(5, $rekap['harian'][0]['jumlah']);
        $this->assertStringContainsString('Acara Juni 1', $rekap['harian'][0]['keterangan']);
        $this->assertStringContainsString('Acara Juni 2', $rekap['harian'][0]['keterangan']);
        $this->assertStringNotContainsString('Acara Mei', $rekap['harian'][0]['keterangan']);
        $this->assertStringNotContainsString('Acara Undo', $rekap['harian'][0]['keterangan']);
        $this->assertStringNotContainsString('Acara Aman', $rekap['harian'][0]['keterangan']);
    }

    public function test_export_excel_rekap_bulanan_format_dua_tabel_gambar_2(): void
    {
        $bHarian = Barang::create(['nama_barang' => 'Garpu', 'satuan' => 'pcs', 'kode_qr' => 'EX1', 'stok_total' => 50, 'stok_baik' => 48]);
        $bChina = Barang::create(['nama_barang' => 'Mangkuk China', 'satuan' => 'pcs', 'kode_qr' => 'EX2', 'stok_total' => 50, 'stok_baik' => 47]);

        $this->catatKembali($bHarian, 'Harian 1', '2026-06-05', 10, hilang: 2);
        $this->catatKembali($bChina, 'Wedding 1', '2026-06-06', 10, berat: 3, keterangan: 'retak');

        $res = $this->get('/laporan/bulanan/excel?bulan=2026-06')->assertOk();
        $res->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $tmp = tempnam(sys_get_temp_dir(), 'rekap_');
        file_put_contents($tmp, $res->streamedContent() ?: $res->getContent());
        $sheet = IOFactory::load($tmp)->getActiveSheet();
        @unlink($tmp);

        $this->assertSame('LAPORAN KEHILANGAN DAN KERUSAKAN BARANG HARIAN', $sheet->getCell('A1')->getValue());
        $this->assertSame('LAPORAN KEHILANGAN DAN KERUSAKAN BARANG WEDDING (CHINA)', $sheet->getCell('F1')->getValue());
        $this->assertSame('No', $sheet->getCell('A4')->getValue());
        $this->assertSame('NAMA BARANG', $sheet->getCell('B4')->getValue());
        $this->assertSame('JUMLAH HILANG', $sheet->getCell('C4')->getValue());
        $this->assertSame('KETERANGAN', $sheet->getCell('D4')->getValue());
        $this->assertSame('NAMA BARANG', $sheet->getCell('F4')->getValue());
        $this->assertSame('JUMLAH HILANG', $sheet->getCell('G4')->getValue());
        $this->assertSame('KETERANGAN', $sheet->getCell('H4')->getValue());

        $this->assertSame(1, $sheet->getCell('A5')->getValue());
        $this->assertSame('Garpu', $sheet->getCell('B5')->getValue());
        $this->assertSame(2, $sheet->getCell('C5')->getValue());

        $this->assertSame('Mangkuk China', $sheet->getCell('F5')->getValue());
        $this->assertSame(3, $sheet->getCell('G5')->getValue());
    }

    public function test_keterangan_rekap_bulanan_tercollapse_di_awal_dan_punya_tombol_toggle_semua(): void
    {
        $sendok = Barang::create([
            'nama_barang' => 'Sendok Besar', 'satuan' => 'pcs', 'kode_qr' => 'KT1',
            'stok_total' => 50, 'stok_baik' => 45,
        ]);

        $this->catatKembali($sendok, 'Acara Satu', '2026-06-05', 20, hilang: 2, keterangan: 'ketinggalan');
        $this->catatKembali($sendok, 'Acara Dua', '2026-06-15', 20, berat: 3, keterangan: 'patah');

        $html = $this->get('/laporan/bulanan?bulan=2026-06')->assertOk()->getContent();

        $this->assertStringContainsString('<details class="rekap-ket-toggle">', $html);
        $this->assertStringNotContainsString('<details class="rekap-ket-toggle" open', $html);
        $this->assertStringContainsString('Lihat (2 kejadian)', $html);
        $this->assertStringContainsString('toggleSemuaKeterangan', $html);
        $this->assertStringContainsString('Buka semua', $html);
    }
}

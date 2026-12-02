<?php

namespace Tests\Feature\Fitur;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use App\Models\DetailPengembalian;
use App\Models\Pengembalian;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class FiturBaruTest extends TestCase
{
    private function barang(int $baik = 10, string $kode = 'FTR1'): Barang
    {
        return Barang::create([
            'nama_barang' => 'Sendok', 'satuan' => 'pcs', 'kode_qr' => $kode,
            'stok_total' => $baik, 'stok_baik' => $baik,
            'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
    }

    // ---------- 1. Backup ----------
    public function test_backup_force_menghasilkan_file_sql(): void
    {
        $dir = storage_path('framework/testing/backups');
        File::deleteDirectory($dir);
        config(['backup.path' => $dir]);

        $this->artisan('db:backup', ['--force' => true])->assertExitCode(0);

        $files = glob($dir.'/gudang-*.sql');
        $this->assertNotEmpty($files, 'file backup harus dibuat');
        $isi = file_get_contents($files[0]);
        $this->assertStringContainsString('INSERT INTO', $isi, 'dump harus berisi INSERT');
        $this->assertStringContainsString('CREATE TABLE', $isi, 'dump harus berisi struktur');
    }

    // ---------- 3. Pagination header ----------
    public function test_dashboard_pakai_paginator(): void
    {
        $this->barang(5, 'PG1');
        $res = $this->get('/');
        $res->assertOk();
        $res->assertSee('Tren pemakaian', false); // chart (fitur 8)
    }

    // ---------- 5. Header bersih (tanpa badge status) ----------
    public function test_header_tidak_menampilkan_badge_status(): void
    {
        $this->barang(0, 'HDR1'); // stok habis
        $this->get('/')->assertOk()->assertSee('Gudang', false)->assertDontSee('perlu perhatian', false);
    }

    // ---------- 6. Lokasi datalist ----------
    public function test_edit_barang_punya_datalist_lokasi(): void
    {
        $b = $this->barang(10, 'LOK1');
        Barang::create([
            'nama_barang' => 'Gelas', 'satuan' => 'pcs', 'kode_qr' => 'LOK2',
            'stok_total' => 1, 'stok_baik' => 1, 'lokasi' => 'Rak A',
        ]);
        $this->get('/barang/'.$b->id.'/edit')->assertOk()
            ->assertSee('lokasi-list', false)
            ->assertSee('Rak A', false);
    }

    // ---------- 7. Stock opname ----------
    public function test_opname_menyesuaikan_stok(): void
    {
        $b = $this->barang(10, 'OPN1');
        $this->get('/opname')->assertOk()->assertSee('Stock opname', false);

        $this->post('/opname', ['fisik' => [$b->id => 7]])->assertRedirect();
        $b->refresh();
        $this->assertSame(7, (int) $b->stok_baik, 'stok baik = fisik');
        $this->assertSame(7, (int) $b->stok_total, 'total ikut menyesuaikan (kurang 3)');
    }

    // ---------- 4. Filter laporan per PJ ----------
    public function test_riwayat_filter_penanggung_jawab(): void
    {
        $b = $this->barang(10, 'PJ1');
        $a1 = Acara::create(['nama_acara' => 'Acara Budi', 'tanggal' => '2026-06-10', 'status' => 'selesai', 'penanggung_jawab' => 'Budi']);
        $a2 = Acara::create(['nama_acara' => 'Acara Siti', 'tanggal' => '2026-06-11', 'status' => 'selesai', 'penanggung_jawab' => 'Siti']);
        DetailAcara::create(['acara_id' => $a1->id, 'barang_id' => $b->id, 'jumlah_keluar' => 5]);
        DetailAcara::create(['acara_id' => $a2->id, 'barang_id' => $b->id, 'jumlah_keluar' => 5]);

        foreach ([$a1, $a2] as $a) {
            $p = Pengembalian::create(['tanggal_pulang' => $a->tanggal, 'dicatat_oleh' => 'admin']);
            $p->acara()->attach($a->id);
            DetailPengembalian::create([
                'pengembalian_id' => $p->id, 'barang_id' => $b->id, 'acara_id' => $a->id,
                'jumlah_kembali' => 5, 'jumlah_hilang' => 0,
            ]);
        }

        $this->get('/riwayat?pj=Budi')->assertOk()
            ->assertSee('Acara Budi', false)
            ->assertDontSee('Acara Siti', false);

        $this->get('/riwayat?pj=Siti')->assertOk()
            ->assertSee('Acara Siti', false)
            ->assertDontSee('Acara Budi', false);
    }
}

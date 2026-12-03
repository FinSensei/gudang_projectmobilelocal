<?php

namespace Tests\Feature\Simulasi;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use App\Models\DetailPengembalian;
use App\Models\LogAktivitas;
use App\Models\Pengembalian;
use App\Models\User;
use App\Services\CheckoutService;
use App\Services\PengembalianService;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Audit4FixTest extends TestCase
{
    private function buatBarang(string $nama = 'Sendok', int $baik = 100, int $total = 100): Barang
    {
        return Barang::create([
            'nama_barang' => $nama,
            'satuan' => 'pcs',
            'kode_qr' => 'A4-'.uniqid(),
            'stok_total' => $total,
            'stok_baik' => $baik,
            'stok_rusak_ringan' => 0,
            'stok_rusak_berat' => 0,
        ]);
    }

    public function test_preview_ke_store_multi_acara_tidak_menggandakan_rusak_atau_hilang(): void
    {
        $b = $this->buatBarang('Sendok', 90, 100);
        $a1 = Acara::create(['nama_acara' => 'Acara 1', 'tanggal' => '2026-06-10', 'status' => 'aktif', 'penanggung_jawab' => 'Budi']);
        $a2 = Acara::create(['nama_acara' => 'Acara 2', 'tanggal' => '2026-06-10', 'status' => 'aktif', 'penanggung_jawab' => 'Siti']);
        DetailAcara::create(['acara_id' => $a1->id, 'barang_id' => $b->id, 'jumlah_keluar' => 5]);
        DetailAcara::create(['acara_id' => $a2->id, 'barang_id' => $b->id, 'jumlah_keluar' => 5]);

        $preview = $this->post('/pengembalian/preview', [
            'acara_ids' => [$a1->id, $a2->id],
            'rusak_ringan' => ["{$a1->id}-{$b->id}" => 0, "{$a2->id}-{$b->id}" => 0],
            'rusak_berat' => ["{$a1->id}-{$b->id}" => 0, "{$a2->id}-{$b->id}" => 0],
            'hilang' => ["{$a1->id}-{$b->id}" => 1, "{$a2->id}-{$b->id}" => 0],
        ])->assertOk();

        // Pastikan review mengirim hidden input per (acara_id-barang_id), bukan barang_id saja
        $preview->assertSee("name=\"hilang[{$a1->id}-{$b->id}]\" value=\"1\"", false);
        $preview->assertSee("name=\"hilang[{$a2->id}-{$b->id}]\" value=\"0\"", false);

        $this->post('/pengembalian', [
            'acara_ids' => [$a1->id, $a2->id],
            'rusak_ringan' => ["{$a1->id}-{$b->id}" => 0, "{$a2->id}-{$b->id}" => 0],
            'rusak_berat' => ["{$a1->id}-{$b->id}" => 0, "{$a2->id}-{$b->id}" => 0],
            'hilang' => ["{$a1->id}-{$b->id}" => 1, "{$a2->id}-{$b->id}" => 0],
            'tanggal' => '2026-06-11',
        ])->assertRedirect('/');

        $d1 = DetailPengembalian::where('acara_id', $a1->id)->where('barang_id', $b->id)->firstOrFail();
        $d2 = DetailPengembalian::where('acara_id', $a2->id)->where('barang_id', $b->id)->firstOrFail();

        $this->assertSame(1, (int) $d1->jumlah_hilang);
        $this->assertSame(4, (int) $d1->jumlah_kembali);
        $this->assertSame(0, (int) $d2->jumlah_hilang, 'acara 2 tidak boleh ikut tercatat hilang');
        $this->assertSame(5, (int) $d2->jumlah_kembali);

        $b->refresh();
        $this->assertSame(99, (int) $b->stok_total);
        $this->assertSame(99, (int) $b->stok_baik);
    }

    public function test_detail_rows_tidak_double_count_keluar_untuk_multi_acara(): void
    {
        $b = $this->buatBarang('Gelas', 92, 100);
        $a1 = Acara::create(['nama_acara' => 'A1', 'tanggal' => '2026-06-10', 'status' => 'selesai']);
        $a2 = Acara::create(['nama_acara' => 'A2', 'tanggal' => '2026-06-10', 'status' => 'selesai']);
        DetailAcara::create(['acara_id' => $a1->id, 'barang_id' => $b->id, 'jumlah_keluar' => 5]);
        DetailAcara::create(['acara_id' => $a2->id, 'barang_id' => $b->id, 'jumlah_keluar' => 3]);

        $p = Pengembalian::create(['tanggal_pulang' => '2026-06-11', 'dicatat_oleh' => 'Admin']);
        $p->acara()->attach([$a1->id, $a2->id]);
        DetailPengembalian::create(['pengembalian_id' => $p->id, 'barang_id' => $b->id, 'acara_id' => $a1->id, 'jumlah_kembali' => 5, 'jumlah_hilang' => 0]);
        DetailPengembalian::create(['pengembalian_id' => $p->id, 'barang_id' => $b->id, 'acara_id' => $a2->id, 'jumlah_kembali' => 3, 'jumlah_hilang' => 0]);

        $rows = $p->detailRows();
        $this->assertCount(2, $rows);
        $this->assertSame(8, array_sum(array_column($rows, 'keluar')), 'total keluar harus 5+3=8, bukan 8+8=16');
    }

    public function test_clamp_pada_rusak_berat_tetap_tercatat_di_log_dan_penyesuaian(): void
    {
        $b = $this->buatBarang('Piring', 90, 100);
        $a = Acara::create(['nama_acara' => 'Acara Clamp', 'tanggal' => '2026-06-10', 'status' => 'aktif']);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 10]);

        $p = Pengembalian::create(['tanggal_pulang' => '2026-06-11', 'dicatat_oleh' => 'Admin']);
        $p->acara()->attach($a->id);
        DetailPengembalian::create([
            'pengembalian_id' => $p->id,
            'barang_id' => $b->id,
            'acara_id' => $a->id,
            'jumlah_kembali' => 8,
            'jumlah_rusak_ringan' => 0,
            'jumlah_rusak_berat' => 5, // total 13 > 10, berat dipotong jadi 2
            'jumlah_hilang' => 0,
        ]);

        $penyesuaian = app(PengembalianService::class)->hitung($p->fresh());

        $this->assertCount(1, $penyesuaian, 'penyesuaian harus dilaporkan walau hanya rusak_berat yang terpotong');
        $this->assertTrue(LogAktivitas::where('aksi', 'pengembalian_clamp')->exists());
    }

    public function test_riwayat_filter_q_tidak_membobol_filter_tanggal_dan_pj(): void
    {
        $b = $this->buatBarang('Tenda', 100, 100);
        $a1 = Acara::create(['nama_acara' => 'Event Jan', 'tanggal' => '2026-01-05', 'status' => 'selesai', 'penanggung_jawab' => 'Budi']);
        $a2 = Acara::create(['nama_acara' => 'Event Feb', 'tanggal' => '2026-02-05', 'status' => 'selesai', 'penanggung_jawab' => 'Siti']);

        foreach ([[$a1, '2026-01-06'], [$a2, '2026-02-06']] as [$a, $tgl]) {
            DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 5]);
            $p = Pengembalian::create(['tanggal_pulang' => $tgl, 'dicatat_oleh' => 'Admin']);
            $p->acara()->attach($a->id);
            DetailPengembalian::create(['pengembalian_id' => $p->id, 'barang_id' => $b->id, 'acara_id' => $a->id, 'jumlah_kembali' => 5, 'jumlah_hilang' => 0]);
        }

        $res = $this->get('/riwayat?dari=2026-01-01&sampai=2026-01-31&pj=Budi&q=Tenda')->assertOk();
        $res->assertSee('Event Jan');
        $res->assertDontSee('Event Feb', false);
        $res->assertSee('/riwayat/excel?dari=2026-01-01', false);
        $res->assertSee('pj=Budi', false);
    }

    public function test_pencatat_pengembalian_memakai_nama_user_login(): void
    {
        $admin = User::create(['name' => 'Pak Gudang', 'email' => 'pak@gudang.id', 'password' => bcrypt('secret'), 'role' => 'admin']);
        $this->actingAs($admin);

        $b = $this->buatBarang('Kursi', 90, 100);
        $a = Acara::create(['nama_acara' => 'Rapat', 'tanggal' => '2026-06-10', 'status' => 'aktif']);
        DetailAcara::create(['acara_id' => $a->id, 'barang_id' => $b->id, 'jumlah_keluar' => 10]);

        $this->post('/pengembalian', [
            'acara_ids' => [$a->id],
            'hilang' => [$b->id => 0],
        ])->assertRedirect('/');

        $this->assertSame('Pak Gudang', Pengembalian::latest('id')->first()->dicatat_oleh);
    }

    public function test_operasi_stok_dan_batal_memakai_row_lock(): void
    {
        $b = $this->buatBarang('Meja', 100, 100);
        $a = Acara::create(['nama_acara' => 'Pameran', 'tanggal' => '2026-06-10', 'status' => 'aktif']);

        $sql = [];
        DB::listen(function ($q) use (&$sql) {
            $sql[] = strtolower($q->sql);
        });

        app(CheckoutService::class)->buat($a, [['barang_id' => $b->id, 'jumlah' => 10]]);
        $this->assertTrue(collect($sql)->contains(fn ($s) => str_contains($s, 'for update')), 'CheckoutService::buat harus lock baris');

        $sql = [];
        $this->post("/acara/{$a->id}/batalkan")->assertRedirect();
        $this->assertTrue(collect($sql)->contains(fn ($s) => str_contains($s, 'for update')), 'AcaraController::batalkan harus lock baris');
    }

    public function test_scan_memakai_jsqr_lokal_dan_get_logout_dinonaktifkan(): void
    {
        $this->assertFileExists(public_path('js/jsQR.js'));
        $this->get('/scan')->assertOk()->assertSee('/js/jsQR.js', false)->assertDontSee('cdn.jsdelivr.net', false);
        $this->get('/logout')->assertStatus(405);
    }
}

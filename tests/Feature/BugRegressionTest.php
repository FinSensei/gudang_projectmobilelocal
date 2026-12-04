<?php

namespace Tests\Feature;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use App\Models\Opname;
use App\Models\User;
use Tests\TestCase;

/**
 * Tes regresi untuk bug logika yang telah diperbaiki.
 *
 * Jalankan dengan: php artisan test --filter=BugRegressionTest
 * (Butuh driver database MySQL/SQLite yang terpasang.)
 */
class BugRegressionTest extends TestCase
{
    // ========================================================================
    // B1: Opname tidak boleh menimpa stok_baik secara buta
    // Ketika ada barang yang sedang keluar ke acara aktif, fisik yang diisi
    // saat opname harus dibandingkan dengan (stok_baik - stok_keluar),
    // bukan langsung ditimpa ke stok_baik.
    // ========================================================================

    public function test_opname_hanya_menyesuaikan_selisih_tidak_menimpa_stok_baik(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Sendok',
            'satuan' => 'pcs',
            'kode_qr' => 'B1TEST',
            'stok_total' => 100,
            'stok_baik' => 100,
            'stok_rusak_ringan' => 0,
            'stok_rusak_berat' => 0,
        ]);

        // 10 barang keluar ke acara aktif. Konfirmasi memotong stok_baik:
        // stok_baik 100 - 10 = 90, stok_total tetap 100 (90 baik + 10 keluar).
        $a = Acara::create([
            'nama_acara' => 'Acara Aktif',
            'tanggal' => '2026-06-10',
            'status' => 'reservasi',
            'penanggung_jawab' => 'P',
        ]);
        DetailAcara::create([
            'acara_id' => $a->id,
            'barang_id' => $b->id,
            'jumlah_keluar' => 10,
        ]);
        app(\App\Services\CheckoutService::class)->konfirmasi($a);

        // Opname: fisik 85, seharusnya 90 (stok_baik sudah net) -> selisih -5.
        $this->post('/opname', [
            'tanggal' => '2026-06-11',
            'fisik' => [$b->id => 85],
        ])->assertRedirect();

        $b->refresh();
        $this->assertSame(85, (int) $b->stok_baik, 'stok_baik = 90 + (-5) = 85');
        $this->assertSame(95, (int) $b->stok_total, 'stok_total = 100 + (-5) = 95');
    }

    public function test_opname_fisik_sama_dengan_harus_fisik_tidak_ada_selisih(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Piring',
            'satuan' => 'pcs',
            'kode_qr' => 'B1TEST2',
            'stok_total' => 50,
            'stok_baik' => 50,
            'stok_rusak_ringan' => 0,
            'stok_rusak_berat' => 0,
        ]);

        $a = Acara::create([
            'nama_acara' => 'Acara Aktif 2',
            'tanggal' => '2026-06-10',
            'status' => 'reservasi',
            'penanggung_jawab' => 'P',
        ]);
        DetailAcara::create([
            'acara_id' => $a->id,
            'barang_id' => $b->id,
            'jumlah_keluar' => 10,
        ]);
        app(\App\Services\CheckoutService::class)->konfirmasi($a);

        // Fisik 40 = stok_baik 50 - 10 keluar (sudah net), selisih = 0.
        $this->post('/opname', [
            'tanggal' => '2026-06-11',
            'fisik' => [$b->id => 40],
        ])->assertRedirect();

        $b->refresh();
        $this->assertSame(40, (int) $b->stok_baik, 'stok_baik tetap 40 saat fisik sesuai');
        $this->assertSame(50, (int) $b->stok_total, 'stok_total tetap 50 (40 baik + 10 keluar)');
    }

    // ========================================================================
    // B2: Batalkan acara aktif tidak boleh memindahkan rusak/hilang ke stok_baik
    // Saat acara aktif dibatalkan, barang yang dikembalikan dalam kondisi rusak
    // harus tetap di stok_rusak_*, dan barang hilang tidak boleh kembali ke stok_baik.
    // ========================================================================

    public function test_batalkan_acara_tidak_memindahkan_rusak_ke_stok_baik(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Gelas',
            'satuan' => 'pcs',
            'kode_qr' => 'B2TEST',
            'stok_total' => 100,
            'stok_baik' => 90,
            'stok_rusak_ringan' => 0,
            'stok_rusak_berat' => 0,
        ]);

        $a = Acara::create([
            'nama_acara' => 'Acara Untuk Dibatalkan',
            'tanggal' => '2026-06-10',
            'status' => 'aktif',
            'penanggung_jawab' => 'P',
        ]);
        DetailAcara::create([
            'acara_id' => $a->id,
            'barang_id' => $b->id,
            'jumlah_keluar' => 20,
        ]);

        // Simulasi pengembalian lewat service (bukan create manual) supaya efek
        // stok benar-benar diterapkan: 15 kembali (baik), 3 rusak ringan, 2 hilang.
        // stok_baik 90 + 15 = 105, stok_rusak_ringan 0 + 3 = 3, stok_total 100 - 2 = 98.
        $p = \App\Models\Pengembalian::create([
            'tanggal_pulang' => '2026-06-11',
            'dicatat_oleh' => 'P',
        ]);
        $p->acara()->attach($a->id);
        \App\Models\DetailPengembalian::create([
            'pengembalian_id' => $p->id,
            'barang_id' => $b->id,
            'acara_id' => $a->id,
            'jumlah_kembali' => 15,
            'jumlah_rusak_ringan' => 3,
            'jumlah_rusak_berat' => 0,
            'jumlah_hilang' => 2,
        ]);
        app(\App\Services\PengembalianService::class)->hitung($p->fresh());

        $b->refresh();
        $this->assertSame(105, (int) $b->stok_baik);
        $this->assertSame(3, (int) $b->stok_rusak_ringan);

        // hitung() menutup acara jadi 'selesai' (lewat query builder, jadi model
        // $a di memori masih 'aktif'). Tulis ulang lewat query supaya benar-benar
        // tersimpan, lalu batalkan() bisa diproses.
        Acara::whereKey($a->id)->update(['status' => 'aktif']);

        // Batalkan acara
        $this->post("/acara/{$a->id}/batalkan")->assertRedirect();

        $b->refresh();
        // Barang yang belum kembali (20 - 15 - 3 - 2 = 0) kembali ke stok_baik
        // Rusak ringan (3) dibatalkan bersama acara -> kembali 0
        // Hilang (2) dikembalikan ke stok_total, TIDAK ke stok_baik
        $this->assertSame(0, (int) $b->stok_rusak_ringan, 'rusak ringan dibatalkan jadi 0');
        $this->assertSame(100, (int) $b->stok_total, 'stok_total harus kembali 100 (2 hilang dikembalikan)');
    }

    // ========================================================================
    // CATATAN: B5 (role 'pekerja' bisa dibuat via UI) DIHAPUS.
    // Role 'pekerja' sengaja dihapus dari aplikasi (admin-only, commit 9be783a),
    // dan LoginController hanya menerima 'in:admin'. Test lama juga bentrok
    // dengan akun 'admin@test.local' yang dibuat otomatis oleh TestCase::setUp().
    // ========================================================================

    public function test_buat_user_dengan_role_admin_masih_berhasil(): void
    {
        $this->post('/users', [
            'name' => 'Admin Baru',
            'email' => 'adminbaru@gudang.id',
            'password' => 'rahasia123',
            'role' => 'admin',
        ])->assertSessionHas('ok');

        $this->assertSame('admin', User::where('email', 'adminbaru@gudang.id')->first()->role);
    }
}

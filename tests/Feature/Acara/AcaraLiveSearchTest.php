<?php

namespace Tests\Feature\Acara;

use App\Models\Acara;
use App\Models\Barang;
use App\Models\DetailAcara;
use App\Models\Kategori;
use Tests\TestCase;

class AcaraLiveSearchTest extends TestCase
{
    public function test_cari_barang_json_menyertakan_ukuran_dan_metadata_lengkap(): void
    {
        $kat = Kategori::create(['nama_kategori' => 'Alat Makan']);

        $b1 = Barang::create([
            'kategori_id' => $kat->id,
            'nama_barang' => 'Sendok Kecil China',
            'satuan' => 'pcs',
            'ukuran' => '14cm',
            'kode_qr' => 'QR-SK1',
            'stok_total' => 50,
            'stok_baik' => 45,
            'lokasi' => 'Rak A1',
        ]);

        $b2 = Barang::create([
            'kategori_id' => $kat->id,
            'nama_barang' => 'Sendok Besar Polos',
            'satuan' => 'pcs',
            'kode_qr' => 'QR-SB1',
            'stok_total' => 20,
            'stok_baik' => 20,
            'lokasi' => null,
        ]);

        $res = $this->getJson('/cari-barang?q=Sendok')
            ->assertOk()
            ->assertJsonCount(2);

        $items = collect($res->json())->keyBy('id');

        $this->assertSame([
            'id' => $b1->id,
            'nama' => 'Sendok Kecil China',
            'ukuran' => '14cm',
            'stok_baik' => 45,
            'stok_total' => 50,
            'lokasi' => 'Rak A1',
            'kode_qr' => 'QR-SK1',
            'kategori' => 'Alat Makan',
        ], $items[$b1->id]);

        $this->assertSame('N/A', $items[$b2->id]['ukuran']);
        $this->assertSame('-', $items[$b2->id]['lokasi']);
    }

    public function test_halaman_acara_pakai_live_search_tanpa_datalist_dan_muat_metadata_barang_aktif(): void
    {
        $kat = Kategori::create(['nama_kategori' => 'Dekorasi']);

        $aktif = Barang::create([
            'kategori_id' => $kat->id,
            'nama_barang' => 'Taplak Meja Putih',
            'satuan' => 'pcs',
            'ukuran' => '2x1m',
            'kode_qr' => 'QR-TP1',
            'stok_total' => 10,
            'stok_baik' => 8,
            'lokasi' => 'Rak B2',
        ]);

        Barang::create([
            'kategori_id' => $kat->id,
            'nama_barang' => 'Taplak Rusak Total',
            'satuan' => 'pcs',
            'ukuran' => '2x1m',
            'kode_qr' => 'QR-TP0',
            'stok_total' => 5,
            'stok_baik' => 0,
            'lokasi' => 'Rak B2',
        ]);

        $res = $this->get('/acara')
            ->assertOk()
            ->assertDontSee('<datalist', false)
            ->assertSee('id="cari"', false)
            ->assertSee('id="cari-acara-hasil"', false)
            ->assertSee('acara-search-list', false)
            ->assertSee('qty-stepper', false)
            ->assertSee('Taplak Meja Putih')
            ->assertDontSee('Taplak Rusak Total')
            ->assertSee('Dekorasi')
            ->assertSee('2x1m')
            ->assertSee('Rak B2')
            ->assertSee('QR-TP1');

        $this->assertStringContainsString('"id":' . $aktif->id, $res->getContent());
    }

    public function test_halaman_acara_mempertahankan_input_lama_saat_validasi_gagal(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Piring Keramik',
            'satuan' => 'pcs',
            'ukuran' => '9 inch',
            'kode_qr' => 'QR-PK1',
            'stok_total' => 30,
            'stok_baik' => 25,
            'lokasi' => 'Rak C1',
        ]);

        $res = $this->from('/acara')
            ->followingRedirects()
            ->post('/acara', [
                'nama_acara' => 'Resepsi Siang',
                'penanggung_jawab' => 'Budi',
                'tanggal' => '2020-01-01',
                'items' => [
                    ['barang_id' => $b->id, 'jumlah' => 4],
                ],
            ])
            ->assertOk()
            ->assertSee('value="Resepsi Siang"', false)
            ->assertSee('value="Budi"', false);

        $this->assertMatchesRegularExpression('/"barang_id":\s*"?' . $b->id . '"?/', $res->getContent());
    }

    public function test_halaman_edit_acara_pakai_live_search_tanpa_select_dan_muat_item_terpilih(): void
    {
        $kat = Kategori::create(['nama_kategori' => 'Peralatan']);

        $piring = Barang::create([
            'kategori_id' => $kat->id,
            'nama_barang' => 'Piring Makan',
            'satuan' => 'pcs',
            'ukuran' => '10 inch',
            'kode_qr' => 'QR-PM1',
            'stok_total' => 100,
            'stok_baik' => 80,
            'lokasi' => 'Rak A',
        ]);

        $garpu = Barang::create([
            'kategori_id' => $kat->id,
            'nama_barang' => 'Garpu Makan',
            'satuan' => 'pcs',
            'ukuran' => '18cm',
            'kode_qr' => 'QR-GM1',
            'stok_total' => 50,
            'stok_baik' => 50,
            'lokasi' => 'Rak B',
        ]);

        $semuaKeluar = Barang::create([
            'kategori_id' => $kat->id,
            'nama_barang' => 'Habis Terpakai Semua',
            'satuan' => 'pcs',
            'kode_qr' => 'QR-SK0',
            'stok_total' => 15,
            'stok_baik' => 0,
            'lokasi' => 'Rak C',
        ]);

        Barang::create([
            'kategori_id' => $kat->id,
            'nama_barang' => 'Kosong Tidak Terpilih',
            'satuan' => 'pcs',
            'kode_qr' => 'QR-H0',
            'stok_total' => 10,
            'stok_baik' => 0,
            'lokasi' => 'Rak D',
        ]);

        $acara = Acara::create([
            'nama_acara' => 'Resepsi Malam',
            'tanggal' => '2026-12-20',
            'penanggung_jawab' => 'Atha',
            'status' => 'aktif',
        ]);

        DetailAcara::create(['acara_id' => $acara->id, 'barang_id' => $piring->id, 'jumlah_keluar' => 20]);
        DetailAcara::create(['acara_id' => $acara->id, 'barang_id' => $semuaKeluar->id, 'jumlah_keluar' => 15]);

        $res = $this->get("/acara/{$acara->id}/edit")
            ->assertOk()
            ->assertDontSee('<select', false)
            ->assertDontSee('tambahBaris', false)
            ->assertSee('id="cari"', false)
            ->assertSee('id="cari-acara-hasil"', false)
            ->assertSee('acara-search-list', false)
            ->assertSee('qty-stepper', false)
            ->assertSee('Piring Makan')
            ->assertSee('Garpu Makan')
            ->assertSee('Habis Terpakai Semua')
            ->assertDontSee('Kosong Tidak Terpilih')
            ->assertSee('Peralatan')
            ->assertSee('10 inch')
            ->assertSee('QR-PM1');

        $html = $res->getContent();
        $this->assertStringContainsString('"id":' . $piring->id, $html);
        $this->assertStringContainsString('"maks":100', $html);
        $this->assertStringContainsString('"maks":15', $html);
        $this->assertStringContainsString('"jumlah":20', $html);
    }

    public function test_halaman_edit_reservasi_pakai_batas_stok_baik_dan_pulihkan_old_input(): void
    {
        $b = Barang::create([
            'nama_barang' => 'Sendok Soup',
            'satuan' => 'pcs',
            'ukuran' => '16cm',
            'kode_qr' => 'QR-SS1',
            'stok_total' => 12,
            'stok_baik' => 12,
            'lokasi' => 'Rak E',
        ]);

        $acara = Acara::create([
            'nama_acara' => 'Reservasi Pagi',
            'tanggal' => '2026-12-22',
            'penanggung_jawab' => 'Rina',
            'status' => 'reservasi',
        ]);

        DetailAcara::create(['acara_id' => $acara->id, 'barang_id' => $b->id, 'jumlah_keluar' => 5]);

        $this->get("/acara/{$acara->id}/edit")
            ->assertOk()
            ->assertSee('"maks":12', false);

        $res = $this->from("/acara/{$acara->id}/edit")
            ->followingRedirects()
            ->put("/acara/{$acara->id}", [
                'nama_acara' => '',
                'penanggung_jawab' => 'Atha Baru',
                'tanggal' => '2026-12-23',
                'items' => [
                    ['barang_id' => $b->id, 'jumlah' => 7],
                ],
            ])
            ->assertOk()
            ->assertSee('value="Atha Baru"', false);

        $this->assertMatchesRegularExpression('/"barang_id":\s*"?' . $b->id . '"?/', $res->getContent());
    }
}

# SUMMARY — Analisis Proyek Gudang

## Ringkas
Aplikasi manajemen gudang untuk peminjaman alat acara. Laravel 12 + MySQL, UI Blade mobile-first (CSS inline di layout), PWA manifest ada (offline sengaja dilewati). Dua peran: `admin` (kelola penuh) dan pekerja (hanya scan QR). Tujuan utama: catat barang keluar ke acara, catat barang kembali (baik/rusak ringan/rusak berat/hilang), dan lacak kehilangan.

## Peta arsitektur
- **Controllers** (`app/Http/Controllers/Gudang/`): Dashboard(75), Acara(301), Barang(275), Pengembalian(260), Restock(176), Laporan(178). Login(124).
- **Services** (`app/Services/`): `CheckoutService` (reservasi/konfirmasi/buat), `PengembalianService` (hitung kehilangan + clamp), `StokService` (jumlah dipesan), `ExcelExportService`.
- **Models**: Barang (stok_total/baik/rusak_ringan/rusak_berat + soft delete), Acara (status: reservasi→aktif→selesai/batal), DetailAcara (barang per acara), Pengembalian + DetailPengembalian, Kategori, LogAktivitas, User (role).
- **Routes**: middleware `auth` + `role:admin`; scan QR boleh pekerja.

## Alur domain
1. Buat acara → **reservasi** (stok belum dipotong) atau langsung **aktif** (stok dipotong).
2. Konfirmasi reservasi → potong `stok_baik` (dengan `lockForUpdate`, rollback jika kurang).
3. Pengembalian → preview (ringkas) lalu simpan. `PengembalianService::hitung` menormalkan:
   `keluar = baik + ringan + berat + hilang`. Kelebihan dipotong dari berat→ringan→baik. Stok diupdate via query builder (hindari lost update).
4. Undo pengembalian → balikkan stok & status acara ke aktif.

## Kekuatan (sudah baik)
- Transaksi + `lockForUpdate` pada konfirmasi & penyimpanan → aman dari race 2 admin.
- `PengembalianService` menutup celah input melebihi jumlah keluar (clamp + log aktivitas).
- Dashboard memakai `keluarMap()` 1 query (bukan N+1) untuk status pemakaian.
- UI mobile-native: `touch-action`, `safe-area-inset`, cegah zoom iOS (font 17px), hormati `prefers-reduced-motion`, `@media (hover:hover)` agar hover tidak "nyangkut" di HP.
- Login di-throttle 5/menit; CSRF di semua form; soft delete.

## Saran FITUR (prioritas)
P0 (nilai operasional tinggi):
1. **Backup otomatis** ke D:\Backup Gudang jam 12:00 tiap 3 hari (sesuai kebutuhan Anda) — scheduler + mysqldump, plus notifikasi sukses/gagal.
2. **Paginasi / lazy-load** daftar barang & riwayat bila data membesar (sekarang semua di-`get()`).
3. **Traceability per acara**: DetailPengembalian kini per barang (dijumlah lintas acara). Bila 1 barang dipakai 2 acara, tidak jelas acara mana yang hilang. Simpan `acara_id` di detail atau buat baris per (acara, barang).

P1:
4. **Laporan kehilangan per periode/acara/PJ** (filter tanggal + penanggung jawab) + ekspor (sudah ada Excel/PDF, tinggal filter).
5. **Notifikasi stok menipis** (in-app + opsi email/WA) di luar dashboard.
6. **Manajemen lokasi/rak** (saat ini `lokasi` teks bebas) → dropdown agar konsisten, memudahkan opname.
7. **Stock opname / audit stok** berkala (bandingkan fisik vs sistem, catat selisih).
8. **Riwayat perubahan stok** per barang sudah ada; tambahkan grafik tren pemakaian.
9. **Multi-gudang/ruang** bila perlu ekspansi.

P2:
10. **PWA offline penuh** (sengaja dilewati) — pertimbangkan hanya caching halaman baca.
11. **Peran tambahan** (mis. supervisor read-only) & audit siapa mengubah apa.

## Saran UI/UX (prioritas)
1. **Konsistensi collapse**: dashboard & pengembalian punya pola buka-tutup berbeda (dashboard pakai `toggleBarang(id)`, pengembalian kini pakai `this`). Satukan jadi satu komponen pola (satu helper JS generik) — kurangi bug & CSS duplikat.
2. **Umpan balik simpan**: spinner/disable sudah ada saat submit; tambahkan toast singkat "Tersimpan" konsisten di semua aksi (sekarang flash message saja).
3. **Pencarian & filter global** (barang/acara) di header, bukan hanya di dashboard.
4. **Status kosong & loading** yang jelas untuk setiap tabel (sebagian sudah ada).
5. **Aksesibilitas**: `aria-expanded` pada tombol collapse, `aria-live` untuk pesan, label eksplisit pada input angka.
6. **Kamera QR**: butuh HTTPS/localhost (`getUserMedia`). Jika diakses lewat IP LAN http, kamera gagal — sediakan pesan jelas + fallback input kode (sudah ada). Pertimbangkan `BarcodeDetector` native bila tersedia.
7. **Angka stok**: gunakan warna konsisten (baik hijau, ringan kuning, berat merah, keluar biru) — sudah dipakai; pastikan kontras cukup untuk layar gudang yang terang.
8. **Tombol besar khusus sarung tangan** (staf gudang): target sentuh ≥ 54px (sudah), pertimbangkan mode "besar" opsional.

## Quick wins minggu ini
- Backup otomatis (P0-1).
- Paginasi barang (P0-2).
- Satukan helper collapse (UX-1).
- `acara_id` di detail pengembalian (P0-3) untuk kejelasan laporan.

## Catatan
Analisis read-only. Semua item di RISKS.md bersifat heuristik, bukan bug terkonfirmasi.

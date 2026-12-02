# RISKS — Heuristik (bukan bug terkonfirmasi)

## Performa
- **Dashboard memuat seluruh barang** (`Barang::...->get()` tanpa paginasi). Aman untuk ratusan baris; bisa lambat & berat di HP bila ribuan. → pertimbangkan paginasi/lazy-load.
- **`Pengembalian::detailRows()`** melakukan query `Barang` per detail (N+1) dan query `DetailAcara` terpisah. Dipakai di view rekap/PDF; jika detail banyak bisa lambat.
- **`Barang::stokKeluar()` & `statusPemakaian()`** menjalankan query per barang. Dashboard sudah menghindari ini via `keluarMap()`, tetapi jika dipanggil dalam loop di tempat lain akan jadi N+1.
- **Log aktivitas** tumbuh tanpa pemangkasan/rotasi. → jadwalkan arsip.

## Integritas data / domain
- **DetailPengembalian per barang, bukan per acara**: bila barang yang sama keluar di 2 acara, kehilangan dijumlah dan tidak terlacak per acara. Laporan "hilang di acara X" jadi tidak presisi. (Terkait saran fitur P0-3.)
- **Kunci komposit `acara_id-barang_id`**: agregasi memakai `substr` setelah `-` terakhir; mengasumsikan ID numerik (benar saat ini). Jika skema ID berubah (mis. UUID dengan strip) akan salah — beri komentar/uji bila berubah.
- **Clamp pengembalian** memotong kelebihan dari berat→ringan→baik. Ini kebijakan; pastikan sesuai aturan bisnis (mis. seharusnya menolak, bukan menyesuaikan diam-diam). Sudah ada log + peringatan di layar.
- **Undo pengembalian** mengembalikan stok dan status acara ke `aktif`. Pastikan tidak ada pengembalian ganda untuk acara yang sama setelah undo.

## Keamanan
- Pemisahan peran via middleware `role:admin`; pekerja hanya scan. Baik. Tinjau apakah pekerja perlu akses baca stok.
- Login di-throttle; aksi lain tidak. Risiko rendah (internal), tapi pertimbangkan throttle ringan pada aksi tulis massal.
- Semua form memakai `@csrf`. Soft delete aktif. Tidak ditemukan TODO/FIXME/HACK.

## Operasional / lingkungan
- **Kamera QR** memerlukan HTTPS atau localhost (`getUserMedia`). Akses via `http://IP-LAN` akan menolak kamera. Dokumentasikan / sediakan fallback (input kode sudah ada).
- **Dependensi CDN** (`jsQR` via jsdelivr) butuh internet; gudang lantai 1 disebut tidak terjangkau internet → scan kamera bisa gagal di lantai 1. Pertimbangkan bundling library lokal.
- **Backup** belum otomatis (kebutuhan: 12:00 tiap 3 hari ke D:\Backup Gudang). Kehilangan data tanpa backup = risiko tinggi.
- **Database**: pastikan index (`2026_11_25_0001_index_performa`) mencakup kolom filter umum (`barang.nama_barang`, `acara.status`, `detail_acara.acara_id/barang_id`).

## UX
- Dua implementasi collapse berbeda (dashboard vs pengembalian) — risiko bug duplikat ID berulang (baru saja terjadi). Satukan pola.
- `confirm()` bawaan browser untuk aksi destruktif; bisa diganti dialog konsisten, tetapi fungsional.

## Kesimpulan risiko
Tertinggi: **tidak ada backup otomatis** dan **traceability kehilangan per acara**. Sisanya performa skala & UX konsistensi.

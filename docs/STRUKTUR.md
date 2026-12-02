# Struktur Folder — Aplikasi Gudang

Aplikasi ini mengikuti konvensi Laravel 12 (Laravel Sail + MySQL). Folder inti
(`app/`, `resources/`, `routes/`, `config/`, `database/`, `tests/`, `public/`)
**tidak boleh dipindahkan** — autoload, namespace, dan route bergantung padanya.

## Ringkasan folder

| Folder | Isi |
|--------|-----|
| `app/Http/Controllers/Gudang/` | Controller per fitur (Barang, Acara, Pengembalian, Laporan, Restock, Opname, Dashboard) |
| `app/Models/` | Model Eloquent (Barang, Acara, DetailAcara, Pengembalian, DetailPengembalian, Opname, OpnameDetail, LogAktivitas, Kategori) |
| `app/Services/` | Logika bisnis (PengembalianService, BackupService, ExcelExportService) |
| `app/Console/Commands/` | Command artisan (mis. `BackupDatabase` untuk `php artisan db:backup`) |
| `app/Providers/` | Service provider (View composer notifikasi stok di `AppServiceProvider`) |
| `resources/views/gudang/` | Semua halaman Blade (dashboard, barang, acara, pengembalian, riwayat, opname, dll.) |
| `routes/web.php` | Daftar rute aplikasi |
| `routes/console.php` | Jadwal task (mis. backup tiap 3 hari jam 12:00) |
| `config/backup.php` | Konfigurasi backup (path, retensi, interval) |
| `database/migrations/` | Migrasi skema DB |
| `database/seeders/`, `database/factories/` | Seeder & factory |
| `tests/Feature/` | Test per fitur (Pengembalian, Barang, Acara, Stok, Laporan, Fitur, dll.) |
| `public/` | Entry point web (index.php) & aset |
| `storage/` | Cache, log, upload, backup lokal |
| `scripts/` | Skrip bantu (backup.sh, setup portproxy) |
| `docs/` | Dokumentasi (struktur ini + `analysis/` hasil analisis) |
| `_scratch/` | Skrip debug/thrash lokal — **di-gitignore**, bukan bagian aplikasi |
| `backup/` | Backup SQL lama (gitignore) |

## Alur fitur utama

- **Stok & Barang** → `BarangController`, `RestockController`, view `barang*.blade.php`, `restock.blade.php`
- **Acara (peminjaman)** → `AcaraController`, `DetailAcara`
- **Pengembalian** → `PengembalianController` + `PengembalianService` (hitung baik/rusak/hilang), view `pengembalian*.blade.php`
- **Laporan & Riwayat** → `LaporanController` (filter tanggal/PJ, ekspor PDF/Excel)
- **Opname** → `OpnameController`, view `opname.blade.php`
- **Backup** → `BackupService` + `php artisan db:backup`

## Menambah fitur baru

1. Model → `app/Models/`
2. Migrasi → `database/migrations/`
3. Controller → `app/Http/Controllers/Gudang/`
4. View → `resources/views/gudang/`
5. Rute → `routes/web.php`
6. Test → `tests/Feature/<Fitur>/`
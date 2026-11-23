# Gudang — Aplikasi Manajemen Gudang

Aplikasi web manajemen gudang berbasis **Laravel 12** yang berjalan dengan **Laravel Sail** (Docker).

## Teknologi

- **Laravel 12** (PHP 8.3) via Laravel Sail
- **MySQL 8.4**
- **phpMyAdmin**

## Prasyarat

- Docker Desktop (dengan WSL2)
- Composer (untuk inisialisasi awal saja)

## Setup Awal (clone pertama kali)

```bash
# 1. Masuk ke folder project
cd ~/Folder\ PKL/gudang_projectmobilelocal

# 2. Install dependency PHP (membuat folder vendor/ — WAJIB sebelum sail up)
composer install

# 3. Salin file environment
cp .env.example .env

# 4. Generate application key
./vendor/bin/sail artisan key:generate

# 5. Naikkan container
export WWWUSER=$(id -u) WWWGROUP=$(id -g)
./vendor/bin/sail up -d

# 6. Jalankan migrasi database
./vendor/bin/sail artisan migrate
```

> **PENTING:** `composer install` wajib dijalankan lebih dulu. Tanpa `vendor/`, `sail up` akan gagal dengan error:
> `unable to prepare context: path ".../vendor/laravel/sail/runtimes/8.3" not found`

## Menjalankan Aplikasi (setiap hari)

```bash
cd ~/Folder\ PKL/gudang_projectmobilelocal
export WWWUSER=$(id -u) WWWGROUP=$(id -g)
./vendor/bin/sail up -d
```

Lalu buka di browser:

- **Aplikasi:** http://localhost:8080
- **phpMyAdmin:** http://localhost:8081

## Menghentikan Container

```bash
./vendor/bin/sail down
```

## Perintah Laravel (artisan)

Karena PHP & MySQL hidup di dalam container, **jangan** jalankan `php artisan` langsung dari host.
Selalu pakai Sail:

```bash
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan migrate:fresh --seed
./vendor/bin/sail artisan tinker
./vendor/bin/sail artisan route:list
```

## Mengakses dari HP (satu WiFi dengan laptop)

1. Cek IP LAN laptop:
   - Windows: `ipconfig` (lihat `IPv4 Address`, contoh `192.168.100.63`)
   - WSL/Linux: `hostname -I`

2. Ubah `APP_URL` di `.env` agar pakai IP LAN, contoh:
   ```
   APP_URL=http://192.168.100.63:8080
   ```

3. Restart container agar `.env` terbaca ulang:
   ```bash
   ./vendor/bin/sail up -d --force-recreate laravel.test
   ```

4. Pastikan firewall Windows mengizinkan inbound TCP 8080
   (kebijakan: izinkan port 8080).

5. Buka di HP (satu WiFi): `http://192.168.100.63:8080`

> **Catatan:** IP LAN bisa berubah jika laptop pindah jaringan/WiFi. Sesuaikan `APP_URL` kembali.

## Struktur Database

| Tabel | Keterangan |
|---|---|
| `users` | Data pengguna |
| `kategori` | Kategori barang |
| `barang` | Data barang (stok, kondisi, lokasi) |
| `acara` | Acara/event penggunaan barang |
| `detail_acara` | Barang yang dipakai per acara |
| `pengembalian` | Pengajuan pengembalian barang |
| `detail_pengembalian` | Rincian barang yang dikembalikan |
| `acara_pengembalian` | Relasi acara & pengembalian |
| `log_aktivitas` | Log aktivitas pengguna |

## Troubleshooting

| Masalah | Solusi |
|---|---|
| `path ".../vendor/laravel/sail/runtimes/8.3" not found` | Jalankan `composer install` dulu |
| Halaman "Apache2 Ubuntu Default Page" | Port bentrok. Set `APP_PORT=8080` di `.env`, lalu `sail up -d` ulang |
| `php artisan` tidak jalan dari host | Pakai `./vendor/bin/sail artisan ...` |
| Aplikasi tidak bisa diakses dari HP | Cek `APP_URL` = IP LAN, firewall port 8080, HP & laptop satu WiFi |
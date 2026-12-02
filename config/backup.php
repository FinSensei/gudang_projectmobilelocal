<?php

return [
    // Folder tujuan backup. Set BACKUP_PATH di .env untuk mengarahkan ke
    // D:\Backup Gudang (lihat catatan di compose/.env).
    'path' => env('BACKUP_PATH') ?: storage_path('app/backups'),

    // Simpan berapa file terakhir; sisanya dihapus otomatis.
    'keep' => (int) env('BACKUP_KEEP', 20),

    // Interval hari (backup dilewati bila belum jatuh tempo).
    'days' => (int) env('BACKUP_DAYS', 3),

    // Salinan kedua opsional (mis. D:\\Backup Gudang\\mirror).
    'mirror' => env('BACKUP_MIRROR'),
];

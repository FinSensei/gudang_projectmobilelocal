<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupService
{
    /** Folder tujuan backup (dibuat bila belum ada). */
    public function dir(): string
    {
        $p = config('backup.path') ?: storage_path('app/backups');
        if (! File::isDirectory($p)) {
            File::makeDirectory($p, 0755, true);
        }

        return $p;
    }

    /** File backup terbaru (atau null bila belum ada). */
    public function latestFile(): ?string
    {
        $files = glob($this->dir().'/gudang-*.sql') ?: [];
        if (! $files) {
            return null;
        }
        usort($files, fn ($a, $b) => filemtime($b) <=> filemtime($a));

        return $files[0];
    }

    /** Sudah waktunya backup? Belum ada, atau sudah >= $days hari sejak terakhir. */
    public function isDue(?int $days = null): bool
    {
        $days = $days ?? (int) config('backup.days', 3);
        $latest = $this->latestFile();
        if (! $latest) {
            return true;
        }

        return (time() - filemtime($latest)) >= $days * 86400;
    }

    public function targetFilename(): string
    {
        return $this->dir().'/gudang-'.date('Ymd-His').'.sql';
    }

    /** Hapus file lama, sisakan $keep terbaru. Mengembalikan jumlah yang dihapus. */
    /** Salinan kedua (opsional) ke folder mirror, mis. flashdisk/PC lain. */
    public function mirror(string $file): ?string
    {
        $dir = config('backup.mirror');
        if (! $dir) {
            return null;
        }
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        $target = rtrim($dir, '/\\/').'/'.basename($file);
        File::copy($file, $target);

        return $target;
    }

    public function prune(?int $keep = null): int
    {
        $keep = $keep ?? (int) config('backup.keep', 20);
        $files = glob($this->dir().'/gudang-*.sql') ?: [];
        usort($files, fn ($a, $b) => filemtime($b) <=> filemtime($a));

        $removed = 0;
        foreach (array_slice($files, $keep) as $f) {
            if (@unlink($f)) {
                $removed++;
            }
        }

        return $removed;
    }

    /**
     * Dump seluruh database ke file SQL portabel — TANPA bergantung pada binary
     * `mysqldump` (image PHP sering tidak punya klien MySQL). Aman dijalankan
     * di container Laravel mana pun karena memakai koneksi PDO aplikasi.
     */
    public function dump(string $file): void
    {
        $conn = DB::connection();
        $pdo = $conn->getPdo();
        $dbName = $conn->getDatabaseName();

        $tables = array_map(
            fn ($t) => array_values((array) $t)[0],
            DB::select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"')
        );

        $fh = fopen($file, 'w');
        if (! $fh) {
            throw new \RuntimeException('Tidak bisa menulis file backup: '.$file);
        }

        fwrite($fh, "-- Backup gudang {$dbName} — ".date('c')."\n");
        fwrite($fh, "SET FOREIGN_KEY_CHECKS=0;\n");

        foreach ($tables as $table) {
            $createRows = DB::select('SHOW CREATE TABLE `'.$table.'`');
            $createRow = (array) $createRows[0];
            $ddl = $createRow['Create Table'] ?? (array_values($createRow)[1] ?? null);
            if ($ddl === null) {
                continue;
            }

            fwrite($fh, "\n-- Tabel {$table}\nDROP TABLE IF EXISTS `{$table}`;\n{$ddl};\n");

            $cols = null;
            DB::table($table)->orderBy(DB::raw('1'))->chunk(200, function ($chunk) use ($fh, $table, $pdo, &$cols) {
                $values = [];
                foreach ($chunk as $row) {
                    $row = (array) $row;
                    if ($cols === null) {
                        $cols = array_keys($row);
                    }
                    $vals = array_map(
                        fn ($v) => is_null($v) ? 'NULL' : $pdo->quote((string) $v),
                        array_values($row)
                    );
                    $values[] = '('.implode(',', $vals).')';
                }
                if ($values && $cols) {
                    $colSql = implode(',', array_map(fn ($c) => '`'.$c.'`', $cols));
                    fwrite($fh, "INSERT INTO `{$table}` ({$colSql}) VALUES\n".implode(",\n", $values).";\n");
                }
            });
        }

        fwrite($fh, "\nSET FOREIGN_KEY_CHECKS=1;\n");
        fclose($fh);
    }
}

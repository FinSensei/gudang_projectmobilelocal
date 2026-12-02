<?php

namespace App\Console\Commands;

use App\Models\LogAktivitas;
use App\Services\BackupService;
use Illuminate\Console\Command;

class BackupDatabase extends Command
{
    protected $signature = 'db:backup {--force}';

    protected $description = 'Backup database ke folder backup (default tiap 3 hari, jam 12:00).';

    public function handle(BackupService $svc): int
    {
        if (! $this->option('force') && ! $svc->isDue()) {
            $this->info('Belum jatuh tempo (backup terakhir < '.config('backup.days', 3).' hari). Dilewati.');

            return self::SUCCESS;
        }

        $file = $svc->targetFilename();

        try {
            $svc->dump($file);
        } catch (\Throwable $e) {
            $this->error('Backup gagal: '.$e->getMessage());

            return self::FAILURE;
        }

        $mirror = $svc->mirror($file);
        if ($mirror) {
            $this->info('Salinan mirror: '.$mirror);
        }

        $removed = $svc->prune();
        $this->info('Backup tersimpan: '.$file);
        if ($removed > 0) {
            $this->info("{$removed} backup lama dihapus (retensi ".config('backup.keep', 20).').');
        }

        LogAktivitas::create([
            'aksi' => 'backup',
            'entitas' => 'database',
            'keterangan' => basename($file),
        ]);

        return self::SUCCESS;
    }
}

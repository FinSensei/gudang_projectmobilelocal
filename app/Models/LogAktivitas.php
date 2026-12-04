<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    /** Maksimal baris log yang disimpan */
    public const MAX_ROWS = 100;

    protected $table = 'log_aktivitas';

    protected $fillable = ['user_id', 'aksi', 'entitas', 'keterangan'];

    protected static function booted(): void
    {
        // Setiap baris log otomatis terhubung ke pengguna yang sedang bertindak.
        // Closure menerima $model sebagai parameter — di dalam closure statis
        // variabel $this TIDAK tersedia, jadi model harus diambil dari argumen.
        static::creating(function (Model $model) {
            if ($model->user_id === null && auth()->check()) {
                $model->user_id = auth()->id();
            }
        });

        // Simpan hanya MAX_ROWS aktivitas terbaru — sisanya otomatis dibuang.
        static::created(function () {
            $keep = self::orderByDesc('id')->limit(self::MAX_ROWS)->pluck('id');
            self::whereNotIn('id', $keep)->delete();
        });
    }
}

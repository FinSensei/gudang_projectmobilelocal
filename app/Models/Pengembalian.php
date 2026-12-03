<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengembalian extends Model
{
    use SoftDeletes;

    protected $table = 'pengembalian';

    protected $fillable = ['tanggal_pulang', 'dicatat_oleh', 'catatan'];

    protected function casts(): array
    {
        return ['tanggal_pulang' => 'date'];
    }

    public function acara(): BelongsToMany
    {
        return $this->belongsToMany(Acara::class, 'acara_pengembalian', 'pengembalian_id', 'acara_id');
    }

    public function detailPengembalian(): HasMany
    {
        return $this->hasMany(DetailPengembalian::class, 'pengembalian_id');
    }

    // Rincian per barang: keluar, kembali, hilang (untuk view rekap & PDF)
    public function detailRows(): array
    {
        $this->loadMissing(['acara', 'detailPengembalian.barang']);

        $acaraIds = $this->acara->pluck('id')->all();
        $outMap = [];
        $outPerAcara = [];
        DetailAcara::whereIn('acara_id', $acaraIds)->get()->each(function ($d) use (&$outMap, &$outPerAcara) {
            $qty = (int) $d->jumlah_keluar;
            $outMap[$d->barang_id] = ($outMap[$d->barang_id] ?? 0) + $qty;
            $key = $d->acara_id.'-'.$d->barang_id;
            $outPerAcara[$key] = ($outPerAcara[$key] ?? 0) + $qty;
        });

        $rows = [];
        foreach ($this->detailPengembalian as $detail) {
            $keluar = $detail->acara_id
                ? ($outPerAcara[$detail->acara_id.'-'.$detail->barang_id] ?? 0)
                : ($outMap[$detail->barang_id] ?? 0);

            $rows[] = [
                'barang' => $detail->barang?->nama_barang ?? '(barang dihapus)',
                'keluar' => $keluar,
                'kembali' => $detail->jumlah_kembali,
                'hilang' => $detail->jumlah_hilang,
                'tersedia' => $detail->barang?->stok_baik ?? 0,
            ];
        }

        return $rows;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpnameDetail extends Model
{
    protected $table = 'opname_detail';

    protected $fillable = ['opname_id', 'barang_id', 'stok_sistem', 'stok_fisik', 'selisih'];

    protected function casts(): array
    {
        return [
            'stok_sistem' => 'integer',
            'stok_fisik' => 'integer',
            'selisih' => 'integer',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function opname(): BelongsTo
    {
        return $this->belongsTo(Opname::class, 'opname_id');
    }
}

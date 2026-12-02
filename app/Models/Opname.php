<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opname extends Model
{
    protected $table = 'opname';

    protected $fillable = ['tanggal', 'dicatat_oleh', 'catatan'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function detail(): HasMany
    {
        return $this->hasMany(OpnameDetail::class, 'opname_id');
    }
}

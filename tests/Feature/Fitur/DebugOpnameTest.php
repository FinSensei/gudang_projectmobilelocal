<?php

namespace Tests\Feature\Fitur;

use App\Models\Barang;
use Tests\TestCase;

class DebugOpnameTest extends TestCase
{
    public function test_debug(): void
    {
        $b = Barang::create([
            'nama_barang' => 'S', 'satuan' => 'pcs', 'kode_qr' => 'DBG'.rand(),
            'stok_total' => 10, 'stok_baik' => 10, 'stok_rusak_ringan' => 0, 'stok_rusak_berat' => 0,
        ]);
        $r = $this->post('/opname', ['fisik' => [$b->id => 7]]);
        fwrite(STDERR, "\nSTATUS=".$r->status());
        fwrite(STDERR, "\nERRORS=".json_encode(session('errors')?->all()));
        fwrite(STDERR, "\nOKMSG=".json_encode(session('ok')));
        fwrite(STDERR, "\nERRMSG=".json_encode(session('err')));
        $b->refresh();
        fwrite(STDERR, "\nBAIK=".$b->stok_baik."\n");
        $this->assertTrue(true);
    }
}

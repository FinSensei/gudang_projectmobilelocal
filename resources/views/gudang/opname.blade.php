@extends('gudang.layout')

@section('content')
<div class="card">
  <h2>Stock opname</h2>
  <p class="hint">Masukkan jumlah fisik hasil hitung di gudang. Kosongkan bila tidak dihitung. Selisih otomatis menyesuaikan stok baik dan total.</p>

  <form method="POST" action="/opname">
    @csrf
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:10px">
      <label style="flex:1;min-width:160px">Tanggal opname
        <input type="date" name="tanggal" value="{{ now()->toDateString() }}" style="min-height:44px;padding:8px">
      </label>
      <label style="flex:2;min-width:200px">Catatan (opsional)
        <input type="text" name="catatan" placeholder="mis. hitung ulang gudang lantai 2" style="min-height:44px;padding:8px">
      </label>
    </div>
    <div class="table-scroll" style="max-height:62vh">
      <table>
        <tr><th style="width:50%">Barang</th><th style="width:25%">Baik (sistem)</th><th style="width:25%">Fisik</th></tr>
        @foreach($barang as $b)
          <tr>
            <td>{{ $b->nama_barang }}<div class="muted">{{ $b->lokasi ?: '—' }}</div></td>
            <td>{{ $b->stok_baik }}</td>
            <td>
              <input name="fisik[{{ $b->id }}]" type="number" inputmode="numeric" min="0"
                     placeholder="{{ $b->stok_baik }}" style="min-height:44px;padding:8px">
            </td>
          </tr>
        @endforeach
      </table>
    </div>
    <button type="submit">Simpan opname</button>
    <a href="/restock" class="btn sm sec" style="display:block;text-align:center;margin-top:10px">Kembali ke Stok</a>
  </form>
</div>
@endsection

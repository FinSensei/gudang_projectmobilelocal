@extends('gudang.layout')

@section('content')
<div class="card">
  <h2>Langkah 2 — cek ringkasan</h2>
  <p class="hint">Pastikan angka di bawah benar sebelum disimpan. Angka <span class="hi">merah</span> = hilang.</p>
  <div class="table-scroll">
  <table>
    <tr><th>Barang</th><th>Keluar</th><th>Baik</th><th>Ringan</th><th>Berat</th><th>Hilang</th><th>Keterangan</th></tr>
    @foreach($rows as $r)
      <tr>
        <td>{{ $r['nama'] }}</td>
        <td>{{ $r['keluar'] }}</td>
        <td>{{ $r['kembali'] }}</td>
        <td>{{ $r['ringan'] ?? 0 }}</td>
        <td>{{ $r['berat'] ?? 0 }}</td>
        <td class="{{ $r['hilang']>0 ? 'hi' : '' }}">{{ $r['hilang'] }}</td>
        <td class="muted">{{ $r['keterangan'] ?? '' }}</td>
      </tr>
    @endforeach
  </table>
  </div>
  <p style="font-size:18px;margin-top:12px">Total hilang: <b class="{{ $totalHilang>0 ? 'hi' : '' }}" style="font-size:22px">{{ $totalHilang }}</b></p>

  <form method="POST" action="/pengembalian" id="form-final">
    @csrf
    @foreach($acara_ids as $id)
      <input type="hidden" name="acara_ids[]" value="{{ $id }}">
    @endforeach
    @foreach(($rawInputs ?? $rows) as $r)
      @php($k = $r['key'] ?? $r['barang_id'])
      <input type="hidden" name="kembali[{{ $k }}]" value="{{ $r['kembali'] }}">
      <input type="hidden" name="rusak_ringan[{{ $k }}]" value="{{ $r['ringan'] ?? 0 }}">
      <input type="hidden" name="rusak_berat[{{ $k }}]" value="{{ $r['berat'] ?? 0 }}">
      <input type="hidden" name="hilang[{{ $k }}]" value="{{ $r['hilang'] ?? 0 }}">
      <input type="hidden" name="keterangan[{{ $k }}]" value="{{ $r['keterangan'] ?? '' }}">
    @endforeach
    <input type="hidden" name="tanggal" value="{{ $tanggal }}">

    <button type="submit" id="btn-simpan">Simpan pengembalian</button>
    <a href="/pengembalian" class="back">Batal</a>
  </form>
  <script>
    // Cegah double-submit: disable tombol setelah klik
    document.getElementById('form-final').addEventListener('submit', function(){
      var btn = document.getElementById('btn-simpan');
      btn.disabled = true;
      btn.textContent = 'Menyimpan...';
    });
  </script>
</div>
@endsection
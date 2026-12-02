@extends('gudang.layout')

@section('content')
<div class="card">
  <h2>Catat barang kembali</h2>
  <p class="hint">
    Centang acara yang barangnya sudah tiba. Untuk tiap barang isi
    <b>Rusak Ringan</b>, <b>Rusak Berat</b>, dan <b>Hilang</b>.
    Kolom <b>Baik</b> terisi otomatis (sisanya).
  </p>

  @if($aktif->isEmpty())
    <p class="muted">Tidak ada acara aktif.</p>
  @else
  <form method="POST" action="/pengembalian/preview" id="form-kembali">
    @csrf
    @foreach($aktif as $a)
      <div class="item">
        <label style="display:flex;align-items:center;gap:10px;font-size:17px;color:var(--fg);font-weight:700">
          <input type="checkbox" name="acara_ids[]" value="{{ $a->id }}" style="width:auto;min-height:auto">
          {{ $a->nama_acara }}
          <span class="badge aktif">aktif</span>
        </label>
        <div class="muted" style="margin:6px 0 0">
          @foreach($a->detailAcara as $d)
            {{ $d->barang->nama_barang }} {{ $d->jumlah_keluar }} ·
          @endforeach
        </div>

        @foreach($a->detailAcara as $d)
          @php($keluar = (int) $d->jumlah_keluar)
          <div class="retur-row" data-keluar="{{ $keluar }}" data-retur="{{ $a->id }}-{{ $d->barang_id }}">
            <div class="retur-head" onclick="toggleRetur(this)">
              <div style="display:flex;align-items:center;gap:8px">
                <span class="retur-toggle">▸</span>
                <b>{{ $d->barang->nama_barang }}</b>
              </div>
              <div class="muted">keluar {{ $keluar }} · baik {{ $keluar }}</div>
            </div>
            <div class="retur-body" id="retur-body-{{ $a->id }}-{{ $d->barang_id }}" style="display:none">
              <div class="retur-inputs">
                <div class="retur-input">
                  <label>Baik <span class="muted" style="font-weight:400">(otomatis)</span></label>
                  <input data-role="baik" type="number" readonly tabindex="-1"
                         value="{{ $keluar }}" class="baik-input">
                </div>
                <div class="retur-input">
                  <label>Rusak Ringan</label>
                  <input name="rusak_ringan[{{ $a->id }}-{{ $d->barang_id }}]" type="number" inputmode="numeric"
                         min="0" max="{{ $keluar }}" value="0" data-role="ringan">
                </div>
                <div class="retur-input">
                  <label>Rusak Berat</label>
                  <input name="rusak_berat[{{ $a->id }}-{{ $d->barang_id }}]" type="number" inputmode="numeric"
                         min="0" max="{{ $keluar }}" value="0" data-role="berat">
                </div>
                <div class="retur-input">
                  <label>Hilang</label>
                  <input name="hilang[{{ $a->id }}-{{ $d->barang_id }}]" type="number" inputmode="numeric"
                         min="0" max="{{ $keluar }}" value="0" data-role="hilang">
                </div>
              </div>

              <p class="baik-info muted" data-role="info" style="margin:6px 0 0">dari {{ $keluar }} barang keluar</p>

              <label style="margin-top:8px">Keterangan kerusakan (opsional)</label>
              <input name="keterangan[{{ $a->id }}-{{ $d->barang_id }}]" maxlength="255"
                     placeholder="mis. gagang patah, penyok, hilang di acara">
            </div>            </div>
        @endforeach
      </div>
    @endforeach
    <button type="submit" id="btn-simpan">Lanjut — lihat ringkasan</button>
  </form>

  <script>
  (function () {
    function hitung(row) {
      const max     = parseInt(row.dataset.keluar, 10) || 0;
      const ringan  = parseInt(row.querySelector('[data-role=ringan]').value, 10) || 0;
      const berat   = parseInt(row.querySelector('[data-role=berat]').value, 10) || 0;
      const hilang  = parseInt(row.querySelector('[data-role=hilang]').value, 10) || 0;

      const total   = ringan + berat + hilang;
      const baik    = Math.max(0, max - total);
      const out     = row.querySelector('[data-role=baik]');
      const info    = row.querySelector('[data-role=info]');

      out.value = baik;
      out.style.color = total > max ? 'var(--red)' : '';

      if (total > max) {
        info.textContent = 'Lebih ' + (total - max) + ' dari jumlah keluar!';
        info.style.color = 'var(--red)';
      } else if (hilang > 0) {
        info.textContent = 'Baik ' + baik + ' · hilang ' + hilang;
        info.style.color = 'var(--red)';
      } else {
        info.textContent = 'Baik ' + baik + ' dari ' + max + ' barang keluar';
        info.style.color = '';
      }
    }

    document.querySelectorAll('.retur-row').forEach(function (row) {
      row.querySelectorAll('input').forEach(function (inp) {
        inp.addEventListener('input', function () { hitung(row); });
      });
      hitung(row);
    });

    document.getElementById('form-kembali').addEventListener('submit', function () {
      var btn = document.getElementById('btn-simpan');
      btn.disabled = true;
      btn.textContent = 'Memproses...';
    });

    document.querySelectorAll('.retur-row').forEach(function (row) {
      var key = row.dataset.retur || '';
      try {
        var saved = localStorage.getItem('gudang_retur_' + key);
        if (saved === '0') {
          var body = row.querySelector('.retur-body');
          if (body) body.style.display = 'none';
          var tgl = row.querySelector('.retur-toggle');
          if (tgl) tgl.textContent = '▸';
        }
      } catch (e) {}
    });
  })();

  function toggleRetur(head) {
    var row  = head.closest('.retur-row');
    var body = row.querySelector('.retur-body');
    var tgl  = row.querySelector('.retur-toggle');
    var hidden = body.style.display === 'none';
    body.style.display = hidden ? 'block' : 'none';
    tgl.textContent = hidden ? '▼' : '▸';
    try {
      localStorage.setItem('gudang_retur_' + (row.dataset.retur || ''), hidden ? '1' : '0');
    } catch (e) {}
  }
  </script>
  @endif
</div>
@endsection
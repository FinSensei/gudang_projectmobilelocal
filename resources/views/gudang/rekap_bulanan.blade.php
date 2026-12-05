@extends('gudang.layout')

@section('content')
<style>
  @media (min-width:820px){
    .wrap{max-width:980px}
  }
  .rekap-filter{display:flex;gap:10px;flex-wrap:wrap;align-items:end;margin:10px 0 14px}
  .rekap-filter-inp{flex:1 1 180px;min-width:0}
  .rekap-filter-inp label{margin-top:0}
  .rekap-filter-inp input{margin-top:0;min-height:46px}
  .rekap-filter-btns{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
  .rekap-filter-btns button,.rekap-filter-btns .btn{width:auto;min-height:46px;margin:0;padding:10px 16px;box-shadow:none;display:inline-flex;align-items:center;justify-content:center;gap:6px}
  .rekap-filter-btns svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}

  .rekap-stats{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px}
  .rekap-stat{border:1px solid var(--bd);border-radius:var(--r-sm);padding:12px 14px;background:var(--card-2)}
  .rekap-stat.amber{background:var(--amber-bg);border-color:transparent}
  .rekap-stat.blue{background:var(--blue-bg);border-color:transparent}
  .rekap-stat .angka{font-size:26px;font-weight:600;line-height:1.1}
  .rekap-stat.amber .angka{color:var(--amber)}
  .rekap-stat.blue .angka{color:var(--blue)}
  .rekap-stat .l{font-size:13px;color:var(--mut);margin-top:3px}

  .rekap-tabs{display:none;gap:8px;margin-bottom:12px}
  .rekap-tab{flex:1;width:auto;min-height:42px;margin:0;padding:8px 10px;border-radius:999px;font-size:13px;font-weight:600;
    background:var(--card);color:var(--fg);border:1px solid var(--bd);box-shadow:none}
  .rekap-tab.is-active{background:var(--blue-bg);color:var(--blue);border-color:color-mix(in srgb,var(--acc) 45%,var(--bd))}

  .rekap-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;align-items:start}
  .rekap-panel{background:var(--card);border:1px solid var(--bd);border-radius:var(--r);padding:16px;box-shadow:var(--shadow)}
  .rekap-panel.harian{border-top:4px solid var(--amber)}
  .rekap-panel.wedding{border-top:4px solid var(--blue)}
  .rekap-panel-head{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:10px}
  .rekap-panel-title{display:flex;align-items:flex-start;gap:10px;min-width:0}
  .rekap-ic{width:34px;height:34px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0}
  .rekap-ic svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
  .rekap-ic.amber{background:var(--amber-bg);color:var(--amber)}
  .rekap-ic.blue{background:var(--blue-bg);color:var(--blue)}
  .rekap-panel h3{margin:0;font-size:14px;font-weight:600;line-height:1.35;letter-spacing:.01em}
  .rekap-sub{font-size:12px;color:var(--mut);margin-top:2px;text-transform:lowercase}

  .rekap-table table th,.rekap-table table td{font-size:13px;padding:9px 7px;vertical-align:top}
  .rekap-table .col-no{width:36px;text-align:center}
  .rekap-table .col-qty{width:76px;text-align:center;font-weight:600;color:var(--red)}
  .rekap-total-row td{font-weight:600;background:var(--card-2)}

  .rekap-panel-actions{display:flex;align-items:center;gap:6px;flex-wrap:wrap;justify-content:flex-end;flex-shrink:0}
  .rekap-toggle-all{width:auto;min-height:32px;margin:0;padding:5px 10px;border-radius:999px;font-size:12px;font-weight:600;
    background:var(--card-2);color:var(--fg);border:1px solid var(--bd);box-shadow:none}
  .rekap-ket-toggle{margin:0}
  .rekap-ket-toggle summary{list-style:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px;
    padding:5px 9px;border-radius:8px;background:var(--card-2);border:1px solid var(--bd);
    font-size:12px;font-weight:600;color:var(--fg);touch-action:manipulation;min-height:32px;
    user-select:none;-webkit-user-select:none}
  .rekap-ket-toggle summary::-webkit-details-marker{display:none}
  .rekap-ket-toggle summary:active{background:var(--card-3)}
  .rekap-ket-chev{font-size:11px;color:var(--mut);transition:transform .15s ease;flex-shrink:0}
  .rekap-ket-toggle[open] .rekap-ket-chev{transform:rotate(90deg)}
  .rekap-ket-toggle[open] summary{border-color:color-mix(in srgb,var(--acc) 40%,var(--bd))}
  .rekap-ket-list{margin:6px 0 0;padding:8px 10px 8px 24px;border-radius:8px;background:var(--card-2);border:1px solid var(--bd);
    font-size:12px;color:var(--mut);line-height:1.45;word-break:break-word}
  .rekap-ket-list li+li{margin-top:4px}

  .rekap-mobile-list{display:none;gap:8px;margin-top:8px}
  .rekap-m-item{background:var(--card-2);border:1px solid var(--bd);border-radius:12px;padding:10px 12px}
  .rekap-m-top{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px}
  .rekap-m-name{font-size:15px;font-weight:600;color:var(--fg);word-break:break-word}
  .rekap-m-item .rekap-ket-toggle summary{background:var(--card);width:100%;justify-content:space-between;min-height:38px;font-size:13px}
  .rekap-m-item .rekap-ket-list{background:var(--card);font-size:13px}

  @media (max-width:760px){
    .rekap-grid{grid-template-columns:1fr}
  }
  @media (max-width:480px){
    .rekap-filter{flex-direction:column;align-items:stretch}
    .rekap-filter-inp{flex:none}
    .rekap-filter-btns{display:grid;grid-template-columns:1fr 1fr}
    .rekap-filter-btns .rekap-dl{grid-column:1 / -1;width:100%}
    .rekap-filter-btns button,.rekap-filter-btns .btn{width:100%}
    .rekap-tabs{display:flex}
    .rekap-table{display:none}
    .rekap-mobile-list{display:grid}
    .rekap-panel.is-hidden-mobile{display:none}
  }
</style>

<div class="card">
  <div class="card-head">
    <div>
      <h2>Rekap bulanan rusak &amp; hilang</h2>
      <p class="hint" style="margin:2px 0 0">Periode: <b>{{ $rekap['label'] }}</b> · klasifikasi otomatis Harian &amp; Wedding (China).</p>
    </div>
    <a href="/riwayat" class="btn sm sec">Kembali</a>
  </div>

  <form method="GET" action="/laporan/bulanan" class="rekap-filter">
    <div class="rekap-filter-inp">
      <label for="bulan-input">Pilih bulan</label>
      <input id="bulan-input" type="month" name="bulan" value="{{ $bulan }}">
    </div>
    <div class="rekap-filter-btns">
      <button type="submit">Tampilkan</button>
      <a href="/laporan/bulanan/excel?bulan={{ $bulan }}" class="btn sm sec rekap-dl">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M12 18v-6M9 15l3 3 3-3"/></svg>
        Unduh Excel
      </a>
    </div>
  </form>

  <div class="rekap-stats">
    <div class="rekap-stat amber">
      <div class="angka">{{ $rekap['total_harian'] }}</div>
      <div class="l">Total unit Harian ({{ count($rekap['harian']) }} item)</div>
    </div>
    <div class="rekap-stat blue">
      <div class="angka">{{ $rekap['total_wedding'] }}</div>
      <div class="l">Total unit Wedding China ({{ count($rekap['wedding']) }} item)</div>
    </div>
  </div>

  <p class="hint-sm" style="margin:0">Aturan sortir: kategori/nama mengandung <b>China</b> atau <b>Sendok Kecil</b> keluar &gt; 100 masuk ke Wedding (China); selain itu masuk ke Harian.</p>
</div>

<div class="rekap-tabs" role="tablist" aria-label="Pilih kelompok tabel">
  <button type="button" class="rekap-tab is-active" data-tab="all" onclick="pilihRekapTab('all', this)">Semua</button>
  <button type="button" class="rekap-tab" data-tab="harian" onclick="pilihRekapTab('harian', this)">Harian ({{ count($rekap['harian']) }})</button>
  <button type="button" class="rekap-tab" data-tab="wedding" onclick="pilihRekapTab('wedding', this)">Wedding ({{ count($rekap['wedding']) }})</button>
</div>

<div class="rekap-grid">
  <section class="rekap-panel harian" id="panel-harian">
    <div class="rekap-panel-head">
      <div class="rekap-panel-title">
        <span class="rekap-ic amber" aria-hidden="true">
          <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/></svg>
        </span>
        <div>
          <h3>LAPORAN KEHILANGAN DAN KERUSAKAN BARANG HARIAN</h3>
          <div class="rekap-sub">{{ $rekap['label'] }}</div>
        </div>
      </div>
      <div class="rekap-panel-actions">
        @if(!empty($rekap['harian']))
          <button type="button" class="rekap-toggle-all" onclick="toggleSemuaKeterangan('panel-harian', this)">Buka semua</button>
        @endif
        <span class="badge aktif">{{ $rekap['total_harian'] }} unit</span>
      </div>
    </div>

    @if(empty($rekap['harian']))
      <p class="muted" style="margin:6px 0 0">Tidak ada kehilangan/kerusakan Harian pada bulan ini.</p>
    @else
      <div class="table-scroll rekap-table" style="max-height:55vh">
        <table>
          <tr><th class="col-no">No</th><th>NAMA BARANG</th><th class="col-qty">JUMLAH HILANG</th><th>KETERANGAN</th></tr>
          @foreach($rekap['harian'] as $i => $row)
            @php($rincian = $row['rincian'] ?? [$row['keterangan']])
            @php($jmlKejadian = $row['kejadian'] ?? count($rincian))
            <tr>
              <td class="col-no">{{ $i + 1 }}</td>
              <td><b>{{ $row['nama_barang'] }}</b></td>
              <td class="col-qty">{{ $row['jumlah'] }}</td>
              <td>
                <details class="rekap-ket-toggle">
                  <summary>
                    <span>Lihat ({{ $jmlKejadian }} kejadian)</span>
                    <span class="rekap-ket-chev" aria-hidden="true">▸</span>
                  </summary>
                  <ul class="rekap-ket-list">
                    @foreach($rincian as $itemKet)
                      <li>{{ $itemKet }}</li>
                    @endforeach
                  </ul>
                </details>
              </td>
            </tr>
          @endforeach
          <tr class="rekap-total-row">
            <td colspan="2">Total</td>
            <td class="col-qty">{{ $rekap['total_harian'] }}</td>
            <td></td>
          </tr>
        </table>
      </div>

      <div class="rekap-mobile-list">
        @foreach($rekap['harian'] as $i => $row)
          @php($rincian = $row['rincian'] ?? [$row['keterangan']])
          @php($jmlKejadian = $row['kejadian'] ?? count($rincian))
          <div class="rekap-m-item">
            <div class="rekap-m-top">
              <span class="rekap-m-name">{{ $i + 1 }}. {{ $row['nama_barang'] }}</span>
              <span class="badge rusak">{{ $row['jumlah'] }} unit</span>
            </div>
            <details class="rekap-ket-toggle">
              <summary>
                <span>Lihat ({{ $jmlKejadian }} kejadian)</span>
                <span class="rekap-ket-chev" aria-hidden="true">▸</span>
              </summary>
              <ul class="rekap-ket-list">
                @foreach($rincian as $itemKet)
                  <li>{{ $itemKet }}</li>
                @endforeach
              </ul>
            </details>
          </div>
        @endforeach
      </div>
    @endif
  </section>

  <section class="rekap-panel wedding" id="panel-wedding">
    <div class="rekap-panel-head">
      <div class="rekap-panel-title">
        <span class="rekap-ic blue" aria-hidden="true">
          <svg viewBox="0 0 24 24"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87L18.18 22 12 18.56 5.82 22 7 14.14l-5-4.87 7.1-1.01z"/></svg>
        </span>
        <div>
          <h3>LAPORAN KEHILANGAN DAN KERUSAKAN BARANG WEDDING (CHINA)</h3>
          <div class="rekap-sub">{{ $rekap['label'] }}</div>
        </div>
      </div>
      <div class="rekap-panel-actions">
        @if(!empty($rekap['wedding']))
          <button type="button" class="rekap-toggle-all" onclick="toggleSemuaKeterangan('panel-wedding', this)">Buka semua</button>
        @endif
        <span class="badge" style="background:var(--blue-bg);color:var(--blue)">{{ $rekap['total_wedding'] }} unit</span>
      </div>
    </div>

    @if(empty($rekap['wedding']))
      <p class="muted" style="margin:6px 0 0">Tidak ada kehilangan/kerusakan Wedding (China) pada bulan ini.</p>
    @else
      <div class="table-scroll rekap-table" style="max-height:55vh">
        <table>
          <tr><th>NAMA BARANG</th><th class="col-qty">JUMLAH HILANG</th><th>KETERANGAN</th></tr>
          @foreach($rekap['wedding'] as $row)
            @php($rincian = $row['rincian'] ?? [$row['keterangan']])
            @php($jmlKejadian = $row['kejadian'] ?? count($rincian))
            <tr>
              <td><b>{{ $row['nama_barang'] }}</b></td>
              <td class="col-qty">{{ $row['jumlah'] }}</td>
              <td>
                <details class="rekap-ket-toggle">
                  <summary>
                    <span>Lihat ({{ $jmlKejadian }} kejadian)</span>
                    <span class="rekap-ket-chev" aria-hidden="true">▸</span>
                  </summary>
                  <ul class="rekap-ket-list">
                    @foreach($rincian as $itemKet)
                      <li>{{ $itemKet }}</li>
                    @endforeach
                  </ul>
                </details>
              </td>
            </tr>
          @endforeach
          <tr class="rekap-total-row">
            <td>Total</td>
            <td class="col-qty">{{ $rekap['total_wedding'] }}</td>
            <td></td>
          </tr>
        </table>
      </div>

      <div class="rekap-mobile-list">
        @foreach($rekap['wedding'] as $i => $row)
          @php($rincian = $row['rincian'] ?? [$row['keterangan']])
          @php($jmlKejadian = $row['kejadian'] ?? count($rincian))
          <div class="rekap-m-item">
            <div class="rekap-m-top">
              <span class="rekap-m-name">{{ $i + 1 }}. {{ $row['nama_barang'] }}</span>
              <span class="badge rusak">{{ $row['jumlah'] }} unit</span>
            </div>
            <details class="rekap-ket-toggle">
              <summary>
                <span>Lihat ({{ $jmlKejadian }} kejadian)</span>
                <span class="rekap-ket-chev" aria-hidden="true">▸</span>
              </summary>
              <ul class="rekap-ket-list">
                @foreach($rincian as $itemKet)
                  <li>{{ $itemKet }}</li>
                @endforeach
              </ul>
            </details>
          </div>
        @endforeach
      </div>
    @endif
  </section>
</div>

<script>
function toggleSemuaKeterangan(panelId, btn) {
  var panel = document.getElementById(panelId);
  if (!panel) return;
  var items = panel.querySelectorAll('.rekap-ket-toggle');
  var buka = btn.dataset.open !== '1';
  items.forEach(function (el) {
    el.open = buka;
  });
  btn.dataset.open = buka ? '1' : '0';
  btn.textContent = buka ? 'Tutup semua' : 'Buka semua';
}

function pilihRekapTab(mode, btn) {
  document.querySelectorAll('.rekap-tab').forEach(function (el) {
    el.classList.remove('is-active');
  });
  if (btn) btn.classList.add('is-active');

  var h = document.getElementById('panel-harian');
  var w = document.getElementById('panel-wedding');
  if (mode === 'harian') {
    h.classList.remove('is-hidden-mobile');
    w.classList.add('is-hidden-mobile');
  } else if (mode === 'wedding') {
    h.classList.add('is-hidden-mobile');
    w.classList.remove('is-hidden-mobile');
  } else {
    h.classList.remove('is-hidden-mobile');
    w.classList.remove('is-hidden-mobile');
  }
}
</script>
@endsection

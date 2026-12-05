@extends('gudang.layout')

@section('content')
<style>
  .riwayat-stat{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:10px 0 14px}
  .riwayat-stat .box{border:1px solid var(--bd);border-radius:var(--r-sm);padding:12px 14px;background:var(--card-2)}
  .riwayat-stat .box.ok{background:var(--green-bg);border-color:transparent}
  .riwayat-stat .box.warn{background:var(--red-bg);border-color:transparent}
  .riwayat-stat .n{font-size:24px;font-weight:600;line-height:1.1;font-variant-numeric:tabular-nums}
  .riwayat-stat .box.ok .n{color:var(--green)}
  .riwayat-stat .box.warn .n{color:var(--red)}
  .riwayat-stat .l{font-size:13px;color:var(--mut);margin-top:2px}

  .riwayat-filter{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;align-items:end;margin-bottom:12px}
  .riwayat-filter label{margin-top:2px}
  .riwayat-filter input,.riwayat-filter select{margin-top:0;min-height:46px}
  .riwayat-filter-actions{grid-column:1 / -1;display:flex;gap:8px;flex-wrap:wrap;align-items:center}
  .riwayat-filter-actions button,.riwayat-filter-actions .btn{width:auto;min-height:44px;margin:0;padding:10px 16px;box-shadow:none;display:inline-flex;align-items:center;justify-content:center}

  .riwayat-exports{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 14px}
  .riwayat-exports .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:40px}
  .riwayat-exports svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}

  .riwayat-card{border:1px solid var(--bd);border-radius:var(--r-sm);padding:14px;margin:10px 0;background:var(--card);box-shadow:var(--shadow-sm)}
  .riwayat-card.has-hilang{border-left:4px solid var(--red)}
  .riwayat-head{display:flex;justify-content:space-between;align-items:flex-start;gap:10px;margin-bottom:8px}
  .riwayat-title-wrap{flex:1;min-width:0}
  .riwayat-acara-title{display:flex;align-items:flex-start;gap:8px;font-size:17px;font-weight:600;line-height:1.35;color:var(--fg);margin:0;word-break:break-word}
  .riwayat-acara-ic{width:28px;height:28px;border-radius:8px;background:var(--blue-bg);color:var(--blue);display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px}
  .riwayat-acara-ic svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
  .riwayat-acara-chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:4px}
  .acara-chip{display:inline-flex;align-items:center;padding:3px 9px;border-radius:999px;font-size:13px;font-weight:600;background:var(--blue-bg);color:var(--blue)}
  .riwayat-meta{display:flex;flex-wrap:wrap;align-items:center;gap:6px 10px;margin-top:6px;font-size:13px;color:var(--mut)}
  .riwayat-meta-pill{display:inline-flex;align-items:center;padding:2px 8px;border-radius:999px;background:var(--card-2);border:1px solid var(--bd);color:var(--fg);font-size:12px;font-weight:600}
  .riwayat-badges{display:flex;flex-wrap:wrap;gap:6px;justify-content:flex-end;flex-shrink:0}

  .riwayat-mobile-collapse{display:none;margin-top:10px}
  .riwayat-collapse-toggle{list-style:none;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:8px;
    padding:10px 12px;border-radius:12px;background:var(--card-2);border:1px solid var(--bd);
    font-size:14px;font-weight:600;color:var(--fg);touch-action:manipulation;min-height:44px;
    user-select:none;-webkit-user-select:none}
  .riwayat-collapse-toggle::-webkit-details-marker{display:none}
  .riwayat-collapse-toggle:active{background:var(--card-3)}
  .riwayat-collapse-chev{font-size:12px;color:var(--mut);transition:transform .16s ease;flex-shrink:0}
  .riwayat-mobile-collapse[open] .riwayat-collapse-chev{transform:rotate(90deg)}
  .riwayat-mobile-collapse[open] .riwayat-collapse-toggle{border-color:color-mix(in srgb,var(--acc) 35%,var(--bd))}
  .riwayat-mobile-list{display:grid;gap:8px;margin-top:8px}
  .riwayat-m-item{background:var(--card-2);border:1px solid var(--bd);border-radius:12px;padding:10px 12px}
  .riwayat-m-top{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px}
  .riwayat-m-name{font-size:15px;font-weight:600;color:var(--fg);word-break:break-word}
  .riwayat-nums{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:6px;text-align:center}
  .riwayat-num-box{background:var(--card);border:1px solid var(--bd);border-radius:8px;padding:6px 4px}
  .riwayat-num-l{display:block;font-size:11px;color:var(--mut);line-height:1.2}
  .riwayat-num-v{display:block;font-size:15px;font-weight:600;line-height:1.25;font-variant-numeric:tabular-nums;margin-top:2px}
  .riwayat-num-v.ok{color:var(--green)}
  .riwayat-num-v.bad{color:var(--red)}
  .riwayat-num-v.info{color:var(--blue)}

  .riwayat-actions{display:flex;gap:8px;margin-top:12px;flex-wrap:wrap}
  .riwayat-actions .btn{min-height:42px;display:inline-flex;align-items:center;justify-content:center}

  @media (max-width:640px){
    .riwayat-filter{grid-template-columns:1fr 1fr}
    .riwayat-filter-pj,.riwayat-filter-q{grid-column:1 / -1}
  }
  @media (max-width:480px){
    .riwayat-scroll{max-height:none !important;overflow:visible !important;padding-right:0 !important}
    .riwayat-filter-actions{display:grid;grid-template-columns:1fr 1fr}
    .riwayat-filter-actions button,.riwayat-filter-actions .btn{width:100%}
    .riwayat-exports{display:grid;grid-template-columns:1fr 1fr}
    .riwayat-exports .btn{width:100%}
    .riwayat-exports .rekap-link{grid-column:1 / -1}
    .riwayat-table{display:none}
    .riwayat-mobile-collapse{display:block}
    .riwayat-head{flex-direction:column;gap:8px}
    .riwayat-badges{justify-content:flex-start}
    .riwayat-actions{display:grid;grid-template-columns:1fr 1fr}
    .riwayat-actions form{display:contents}
    .riwayat-actions .btn{width:100%}
  }
</style>

<div class="card">
  <h2>Rekap pengembalian</h2>
  <p class="hint">Rincian tiap gelombang — nama acara, barang kembali, dan barang hilang.</p>

  <div class="riwayat-stat">
    <div class="box ok">
      <div class="n">{{ $totalKembali ?? 0 }}</div>
      <div class="l">Unit kembali</div>
    </div>
    <div class="box {{ ($totalHilang ?? 0) > 0 ? 'warn' : '' }}">
      <div class="n">{{ $totalHilang ?? 0 }}</div>
      <div class="l">Unit hilang</div>
    </div>
  </div>

  <form method="GET" action="/riwayat" class="riwayat-filter">
    <div>
      <label>Dari tanggal</label>
      <input type="date" name="dari" value="{{ $dari ?? '' }}">
    </div>
    <div>
      <label>Sampai tanggal</label>
      <input type="date" name="sampai" value="{{ $sampai ?? '' }}">
    </div>
    <div class="riwayat-filter-pj">
      <label>Penanggung jawab</label>
      <select name="pj">
        <option value="">Semua PJ</option>
        @foreach(($pjList ?? []) as $p)
          <option value="{{ $p }}" {{ ($pj ?? '') === $p ? 'selected' : '' }}>{{ $p }}</option>
        @endforeach
      </select>
    </div>
    <div class="riwayat-filter-q">
      <label>Cari</label>
      <input name="q" value="{{ $q ?? '' }}" placeholder="nama acara / barang">
    </div>
    <div class="riwayat-filter-actions">
      <button type="submit">Terapkan</button>
      <a href="/riwayat" class="btn sm sec">Reset</a>
    </div>
  </form>

  <div class="riwayat-exports">
    @php($qs = http_build_query(array_filter(['dari' => $dari ?? null, 'sampai' => $sampai ?? null, 'q' => $q ?? null, 'pj' => $pj ?? null], fn($v) => $v !== null && $v !== '')))
    <a href="/riwayat/pdf{{ $qs ? '?'.$qs : '' }}" class="btn sm">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M12 18v-6M9 15l3 3 3-3"/></svg>
      Unduh PDF
    </a>
    <a href="/riwayat/excel{{ $qs ? '?'.$qs : '' }}" class="btn sm sec">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg>
      Unduh Excel
    </a>
    <a href="/laporan/bulanan" class="btn sm sec rekap-link">
      <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/></svg>
      Rekap bulanan
    </a>
  </div>

  @if($pengembalian->isEmpty())
    <p class="muted">{{ ($q ?? '') !== '' || ($dari ?? '') !== '' || ($sampai ?? '') !== '' || ($pj ?? '') !== '' ? 'Tidak ada hasil untuk filter itu.' : 'Belum ada pengembalian.' }}</p>
  @else
    <div class="scroll riwayat-scroll" style="max-height:60vh">
      @foreach($pengembalian as $p)
        @php($rows = $p->detailRows())
        @php($acaraNames = $p->acara->pluck('nama_acara')->filter()->values())
        @php($pjNames = $p->acara->pluck('penanggung_jawab')->filter()->unique()->values())
        @php($hilangBatch = (int) $p->detailPengembalian->sum('jumlah_hilang'))
        @php($kembaliBatch = (int) $p->detailPengembalian->sum('jumlah_kembali'))
        <div class="riwayat-card {{ $hilangBatch > 0 ? 'has-hilang' : '' }}">
          <div class="riwayat-head">
            <div class="riwayat-title-wrap">
              <div class="riwayat-acara-title">
                <span class="riwayat-acara-ic" aria-hidden="true">
                  <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/></svg>
                </span>
                <span>{{ $acaraNames->isNotEmpty() ? $acaraNames->join(' · ') : 'Pengembalian #'.$p->id }}</span>
              </div>
              @if($acaraNames->count() > 1)
                <div class="riwayat-acara-chips">
                  @foreach($acaraNames as $nm)
                    <span class="acara-chip">{{ $nm }}</span>
                  @endforeach
                </div>
              @endif
              <div class="riwayat-meta">
                <span>Pulang: <b>{{ $p->tanggal_pulang?->format('d M Y') ?: '-' }}</b></span>
                @if($pjNames->isNotEmpty())
                  <span class="riwayat-meta-pill">PJ: {{ $pjNames->join(', ') }}</span>
                @endif
                @if($p->dicatat_oleh)
                  <span>Dicatat: {{ $p->dicatat_oleh }}</span>
                @endif
              </div>
            </div>
            <div class="riwayat-badges">
              @if($hilangBatch > 0)
                <span class="badge rusak">hilang {{ $hilangBatch }}</span>
              @endif
              <span class="badge selesai">selesai</span>
            </div>
          </div>

          <div class="table-scroll cols5 riwayat-table">
            <table>
              <tr><th>Barang</th><th>Keluar</th><th>Kembali</th><th>Hilang</th><th>Tersedia</th></tr>
              @foreach(array_slice($rows, 0, 4) as $r)
                <tr>
                  <td>{{ $r['barang'] }}</td>
                  <td>{{ $r['keluar'] }}</td>
                  <td>{{ $r['kembali'] }}</td>
                  <td class="{{ $r['hilang'] > 0 ? 'hi' : '' }}">{{ $r['hilang'] }}</td>
                  <td>{{ $r['tersedia'] }}</td>
                </tr>
              @endforeach
              @if(count($rows) > 4)
                <tr><td colspan="5" style="text-align:center;color:var(--mut)">&#8943; {{ count($rows) - 4 }} barang lagi</td></tr>
              @endif
            </table>
          </div>

          <details class="riwayat-mobile-collapse">
            <summary class="riwayat-collapse-toggle">
              <span>Daftar barang ({{ count($rows) }} item · kembali {{ $kembaliBatch }})</span>
              <span class="riwayat-collapse-chev" aria-hidden="true">▸</span>
            </summary>
            <div class="riwayat-mobile-list">
              @foreach(array_slice($rows, 0, 4) as $r)
                <div class="riwayat-m-item">
                  <div class="riwayat-m-top">
                    <span class="riwayat-m-name">{{ $r['barang'] }}</span>
                    @if($r['hilang'] > 0)
                      <span class="badge rusak">hilang {{ $r['hilang'] }}</span>
                    @endif
                  </div>
                  <div class="riwayat-nums">
                    <div class="riwayat-num-box">
                      <span class="riwayat-num-l">Keluar</span>
                      <span class="riwayat-num-v">{{ $r['keluar'] }}</span>
                    </div>
                    <div class="riwayat-num-box">
                      <span class="riwayat-num-l">Kembali</span>
                      <span class="riwayat-num-v ok">{{ $r['kembali'] }}</span>
                    </div>
                    <div class="riwayat-num-box">
                      <span class="riwayat-num-l">Hilang</span>
                      <span class="riwayat-num-v {{ $r['hilang'] > 0 ? 'bad' : '' }}">{{ $r['hilang'] }}</span>
                    </div>
                    <div class="riwayat-num-box">
                      <span class="riwayat-num-l">Tersedia</span>
                      <span class="riwayat-num-v info">{{ $r['tersedia'] }}</span>
                    </div>
                  </div>
                </div>
              @endforeach
              @if(count($rows) > 4)
                <div class="muted" style="text-align:center;font-size:13px">&#8943; {{ count($rows) - 4 }} barang lagi (ketuk Detail)</div>
              @endif
            </div>
          </details>

          <div class="riwayat-actions">
            <a href="/riwayat/{{ $p->id }}" class="btn sm sec">Detail</a>
            <form method="POST" action="/pengembalian/{{ $p->id }}/undo" style="margin:0" onsubmit="return confirm('Batalkan pengembalian ini? Stok akan dikembalikan.')">
              @csrf
              <button type="submit" class="btn sm sec" style="color:var(--red);border-color:var(--red)">Undo</button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
    <p class="hint" style="text-align:center;margin-top:10px">{{ $pengembalian->total() }} gelombang ditampilkan</p>
    <div style="margin-top:10px">{{ $pengembalian->links() }}</div>
  @endif
</div>
@endsection

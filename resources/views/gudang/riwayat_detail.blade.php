@extends('gudang.layout')

@section('content')
<style>
  .riwayat-detail-head{border:1px solid var(--bd);border-radius:var(--r-sm);padding:12px 14px;background:var(--card-2);margin:10px 0 14px}
  .riwayat-acara-title{display:flex;align-items:flex-start;gap:8px;font-size:17px;font-weight:600;line-height:1.35;color:var(--fg);margin:0;word-break:break-word}
  .riwayat-acara-ic{width:28px;height:28px;border-radius:8px;background:var(--blue-bg);color:var(--blue);display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px}
  .riwayat-acara-ic svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
  .riwayat-meta{display:flex;flex-wrap:wrap;align-items:center;gap:6px 10px;margin-top:8px;font-size:13px;color:var(--mut)}
  .riwayat-meta-pill{display:inline-flex;align-items:center;padding:2px 8px;border-radius:999px;background:var(--card);border:1px solid var(--bd);color:var(--fg);font-size:12px;font-weight:600}

  .riwayat-mobile-list{display:none;gap:8px;margin-top:10px}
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

  @media (max-width:480px){
    .riwayat-table{display:none}
    .riwayat-mobile-list{display:grid}
  }
</style>

@php($rows = $p->detailRows())
@php($acaraNames = $p->acara->pluck('nama_acara')->filter()->values())
@php($pjNames = $p->acara->pluck('penanggung_jawab')->filter()->unique()->values())

<div class="card">
  <h2>Detail pengembalian</h2>

  <div class="riwayat-detail-head">
    <div class="riwayat-acara-title">
      <span class="riwayat-acara-ic" aria-hidden="true">
        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/></svg>
      </span>
      <span>{{ $acaraNames->isNotEmpty() ? $acaraNames->join(' · ') : 'Pengembalian #'.$p->id }}</span>
    </div>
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

  <div class="table-scroll cols5 riwayat-table">
    <table>
      <tr><th>Barang</th><th>Keluar</th><th>Kembali</th><th>Hilang</th><th>Tersedia</th></tr>
      @foreach($rows as $r)
        <tr>
          <td>{{ $r['barang'] }}</td>
          <td>{{ $r['keluar'] }}</td>
          <td>{{ $r['kembali'] }}</td>
          <td class="{{ $r['hilang']>0 ? 'hi' : '' }}">{{ $r['hilang'] }}</td>
          <td>{{ $r['tersedia'] }}</td>
        </tr>
      @endforeach
    </table>
  </div>

  <div class="riwayat-mobile-list">
    @foreach($rows as $r)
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
  </div>

  <a href="/riwayat" class="btn sec" style="margin-top:12px">Kembali ke rekap</a>
</div>
@endsection

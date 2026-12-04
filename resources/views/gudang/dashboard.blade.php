@extends('gudang.layout')

@section('content')
<style>
  .dash-head{display:flex;align-items:center;gap:10px;margin-bottom:12px}
  .dash-head h2{margin:0}
  .dash-head-between{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:12px}
  .dash-head-between .dash-head{margin-bottom:0}
  .dash-ic{width:34px;height:34px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0}
  .dash-ic svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
  .dash-ic.blue{background:var(--blue-bg);color:var(--blue)}
  .dash-ic.amber{background:var(--amber-bg);color:var(--amber)}
  .dash-ic.green{background:var(--green-bg);color:var(--green)}
  .dash-ic.red{background:var(--red-bg);color:var(--red)}

  .dash-stats{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
  .dash-stat-box{border:1px solid var(--bd);border-radius:var(--r-sm);padding:12px 14px;background:var(--card-2)}
  .dash-stat-box.blue{background:var(--blue-bg);border-color:transparent}
  .dash-stat-box.amber{background:var(--amber-bg);border-color:transparent}
  .dash-stat-box.red{background:var(--red-bg);border-color:transparent}
  .dash-stat-top{display:flex;align-items:center;gap:6px;font-size:13px;color:var(--mut);margin-bottom:6px;line-height:1.25}
  .dash-stat-top svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}
  .dash-stat-box .angka{font-size:26px;font-weight:600;line-height:1.1}
  .dash-stat-box.blue .angka,.dash-stat-box.blue .dash-stat-top svg{color:var(--blue)}
  .dash-stat-box.amber .angka,.dash-stat-box.amber .dash-stat-top svg{color:var(--amber)}
  .dash-stat-box.red .angka,.dash-stat-box.red .dash-stat-top svg{color:var(--red)}

  .dash-quick{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-bottom:14px}
  .dash-quick a{display:flex;align-items:center;gap:10px;padding:12px 13px;border-radius:var(--r);background:var(--card);
    border:1px solid var(--bd);text-decoration:none;color:var(--fg);font-size:15px;font-weight:600;min-height:60px;box-shadow:var(--shadow-sm)}
  .dash-quick a:active{background:var(--card-3)}
  .dash-quick .qa-ic{width:40px;height:40px}
  .dash-quick .qa-ic svg{width:20px;height:20px}

  .dash-search{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1fr) auto;gap:8px;align-items:start;margin-bottom:14px}
  .dash-search input,.dash-search select{margin-top:0;min-height:46px}
  .dash-search button{margin-top:0;min-height:46px;width:auto;padding:10px 18px}

  .list li.barang-item{display:block;overflow:hidden;max-width:100%}
  .barang-top{display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
  .barang-top .barang-head{flex:1;min-width:0}
  .barang-right{text-align:right;flex-shrink:0}
  .barang-right .angka{font-size:22px;line-height:1.15}
  .barang-actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
  .barang-actions form{margin:0}
  .barang-actions .aksi-barang{min-height:36px;padding:7px 14px;margin:0;width:auto;box-shadow:none;font-size:13px;font-weight:600}

  .cari-dropdown{margin-top:6px;border:1px solid var(--bd);border-radius:var(--r-sm);background:var(--card);box-shadow:var(--shadow);display:none}
  .cari-dropdown.show{display:block}
  .cari-item{padding:10px 12px;border-bottom:1px solid var(--bd);cursor:pointer;display:flex;flex-direction:column;gap:4px}
  .cari-item:last-child{border-bottom:0}
  .cari-item:active{background:color-mix(in srgb,var(--acc) 8%,transparent)}
  .cari-nama{font-weight:600;font-size:15px;color:var(--fg)}
  .cari-meta{font-size:12px;color:var(--mut)}
  .cari-empty{padding:10px 12px;font-size:14px;color:var(--mut);text-align:center}

  @media (hover: hover) and (pointer: fine){
    .dash-quick a:hover{border-color:color-mix(in srgb,var(--acc) 35%,var(--bd));box-shadow:var(--shadow)}
  }
  @media (max-width:480px){
    .dash-scroll{max-height:none !important;overflow:visible !important;padding-right:0 !important}
    .dash-quick{gap:8px}
    .dash-quick a{padding:11px 10px;font-size:14px;gap:8px;min-height:58px}
    .dash-quick .qa-ic{width:36px;height:36px}
    .dash-quick .qa-ic svg{width:18px;height:18px}
    .dash-search{grid-template-columns:1fr auto}
    .dash-search-q{grid-column:1 / -1}
  }
</style>

<div class="card">
  <div class="dash-head">
    <span class="dash-ic blue" aria-hidden="true">
      <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
    </span>
    <h2>Ringkasan</h2>
  </div>
  <div class="dash-stats">
    <div class="dash-stat-box blue">
      <div class="dash-stat-top">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/></svg>
        <span>Jenis barang</span>
      </div>
      <div class="angka">{{ $barang->total() }}</div>
    </div>
    <div class="dash-stat-box amber">
      <div class="dash-stat-top">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/></svg>
        <span>Acara aktif</span>
      </div>
      <div class="angka">{{ $acaraAktif->count() }}</div>
    </div>
    <div class="dash-stat-box blue">
      <div class="dash-stat-top">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
        <span>Total barang dimiliki</span>
      </div>
      <div class="angka">{{ $totalDimiliki }}</div>
    </div>
    <div class="dash-stat-box {{ $totalHilang > 0 ? 'red' : 'amber' }}">
      <div class="dash-stat-top">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/></svg>
        <span>Total barang hilang</span>
      </div>
      <div class="angka">{{ $totalHilang }}</div>
    </div>
  </div>
</div>

{{-- Perlu perhatian: reservasi menunggu + stok habis --}}
@php($perlu = $reservasiPending->count() + $stokHabis->count())
<div class="card {{ $perlu > 0 ? 'amber' : '' }}">
  <div class="dash-head">
    <span class="dash-ic {{ $perlu > 0 ? 'amber' : 'green' }}" aria-hidden="true">
      <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
    </span>
    <h2 {{ $perlu > 0 ? 'class="amber-text"' : '' }}>
      Perlu perhatian
      @if($perlu > 0)<span class="badge aktif">{{ $perlu }}</span>@endif
    </h2>
  </div>

  @if($perlu === 0)
    <p class="muted" style="margin:0">Semua aman — tidak ada reservasi menunggu, tidak ada stok habis.</p>
  @endif

  @if($reservasiPending->isNotEmpty())
    <p class="hint-sm">Reservasi menunggu konfirmasi — stok belum dipotong:</p>
    @foreach($reservasiPending as $r)
      <div class="item">
        <div class="top">
          <b>{{ $r->nama_acara }}</b>
          <span class="badge aktif">reservasi</span>
        </div>
        <div class="muted">{{ $r->tanggal?->format('d M Y') }} · {{ $r->detailAcara->count() }} jenis barang</div>
        <div class="row-actions">
          <form method="POST" action="/acara/{{ $r->id }}/konfirmasi" style="margin:0"
                onsubmit="return confirm('Konfirmasi reservasi ini? Stok akan dipotong.')">
            @csrf
            <button type="submit" class="btn sm">Konfirmasi</button>
          </form>
          <a href="/acara/{{ $r->id }}/edit" class="btn sm sec">Edit</a>
        </div>
      </div>
    @endforeach
  @endif

  @if($stokHabis->isNotEmpty())
    <p class="hint-sm">Stok baik habis:</p>
    @foreach($stokHabis as $s)
      <div class="item">
        <div class="top">
          <b>{{ $s->nama_barang }}</b>
          <span class="badge rusak">habis</span>
        </div>
        <div class="muted">kode {{ $s->kode_qr }} · {{ $s->lokasi ?: 'tanpa lokasi' }}</div>
        <div class="row-actions">
          <a href="/barang/{{ $s->id }}/edit" class="btn sm sec">Tambah stok</a>
        </div>
      </div>
    @endforeach
  @endif
</div>

@if($lowStock->isNotEmpty())
<div class="card" style="border-color:var(--red)">
  <div class="dash-head">
    <span class="dash-ic red" aria-hidden="true">
      <svg viewBox="0 0 24 24"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/></svg>
    </span>
    <h2 style="color:var(--red)">Stok habis / menipis <span class="badge rusak">{{ $lowStock->count() }}</span></h2>
  </div>
  <p class="hint">Stok baik 0 (habis) atau kurang dari 10% (menipis) — segera restock.</p>
  <div class="scroll dash-scroll">
    <ul class="list">
      @foreach($lowStock as $b)
        <li>
          <div><b>{{ $b->nama_barang }}</b><div class="muted">{{ $b->lokasi ?: 'tanpa lokasi' }}</div></div>
          <div style="text-align:right">
            <span class="badge {{ $b->statusStok()==='habis' ? 'rusak' : 'aktif' }}">{{ $b->statusStok() }}</span>
            <div class="muted">baik {{ $b->stok_baik }} / {{ $b->stok_total }}</div>
          </div>
        </li>
      @endforeach
    </ul>
  </div>
</div>
@endif

<div class="card">
  <div class="dash-head">
    <span class="dash-ic blue" aria-hidden="true">
      <svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M18 9l-5 5-4-4-3 3"/></svg>
    </span>
    <h2>Tren pemakaian (6 bulan)</h2>
  </div>
  @php($maxTren = max(1, max(array_map(fn($m) => $m['value'], $trenBulan ?: [['value'=>0]]))))
  <div style="display:flex;align-items:flex-end;gap:8px;height:130px;padding-top:8px">
    @foreach($trenBulan as $m)
      <div style="flex:1;text-align:center;display:flex;flex-direction:column;justify-content:flex-end;height:100%">
        <div style="height:{{ (int) round(($m['value']/$maxTren)*90) }}px;background:var(--acc);border-radius:6px 6px 0 0;min-height:2px"></div>
        <div class="muted" style="font-size:11px;margin-top:4px">{{ $m['label'] }}</div>
        <div class="muted" style="font-size:11px">{{ $m['value'] }}</div>
      </div>
    @endforeach
  </div>
</div>

<div class="dash-quick">
  <a href="/barang" class="qa-green">
    <span class="qa-ic"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="M12 8v8M8 12h8"/></svg></span>
    Tambah barang
  </a>
  <a href="/pengembalian" class="qa-blue">
    <span class="qa-ic"><svg viewBox="0 0 24 24"><path d="M9 14 4 9l5-5"/><path d="M4 9h11a5 5 0 0 1 0 10h-3"/></svg></span>
    Catat barang kembali
  </a>
  <a href="/acara" class="qa-amber">
    <span class="qa-ic"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/></svg></span>
    Buat acara (keluar)
  </a>
  <a href="/restock" class="qa-amber">
    <span class="qa-ic"><svg viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5 9 5 9-5zM3 8v8l9 5 9-5V8"/><path d="M12 13v8"/></svg></span>
    Tambah stok
  </a>
</div>

<div class="card">
  <div class="dash-head">
    <span class="dash-ic amber" aria-hidden="true">
      <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/><path d="M12 13v3l2 1"/></svg>
    </span>
    <h2>Acara aktif <span class="muted" style="font-weight:400">(sedang keluar)</span></h2>
  </div>
  @if($acaraAktif->isEmpty())
    <p class="muted" style="margin:0">Tidak ada acara aktif.</p>
  @else
    <div class="scroll dash-scroll">
    <ul class="list">
      @foreach($acaraAktif as $a)
        <li>
          <div>
            <b style="font-size:17px">{{ $a->nama_acara }}</b>
            <div class="muted">{{ $a->tanggal?->format('d M Y') }} · {{ $a->detailAcara->sum('jumlah_keluar') }} unit keluar</div>
          </div>
          <span class="badge aktif">aktif</span>
        </li>
      @endforeach
    </ul>
    </div>
  @endif
</div>

<div class="card">
  <div class="dash-head-between">
    <div class="dash-head">
      <span class="dash-ic green" aria-hidden="true">
        <svg viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/></svg>
      </span>
      <div>
        <h2>Stok barang</h2>
        <p class="hint" style="margin:2px 0 0">Kelola stok, tambah/kurangi, atau unduh daftar.</p>
      </div>
    </div>
    <a href="/stok/excel" class="btn sm sec">Unduh Excel</a>
  </div>
  <form method="GET" action="/" class="dash-search">
    <div class="dash-search-q">
      <input name="q" value="{{ $q ?? '' }}" placeholder="Cari nama barang...">
      <div id="cari-hasil" class="cari-dropdown"></div>
    </div>
    <select name="kategori">
      <option value="">Semua kategori</option>
      @foreach($kategori as $k)
        <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
      @endforeach
    </select>
    <button type="submit">Cari</button>
  </form>
  @if($barang->isEmpty())
    <p class="muted">Belum ada barang. Tambah lewat menu Stok.</p>
  @else
    <div class="scroll dash-scroll">
    <ul class="list">
      @foreach($barang as $b)
        @php($st = ($keluarMap[$b->id] ?? 0) > 0 ? 'sedang digunakan' : 'tersedia')
        <li class="barang-item" data-id="{{ $b->id }}">
          <div class="barang-top">
            <div class="barang-head" onclick="toggleBarang('{{ $b->id }}')">
              <div style="display:flex;align-items:center;gap:8px">
                <span class="barang-toggle">▸</span>
                <b style="font-size:17px">{{ $b->nama_barang }}</b>
              </div>
              <div class="muted">{{ $b->lokasi ?: 'tanpa lokasi' }} · baik <span class="green">{{ $b->stok_baik }}</span></div>
            </div>
            <div class="barang-right">
              <div class="angka {{ $st==='sedang digunakan' ? 'amber' : 'green' }}">{{ $b->stok_total }}</div>
              <span class="badge {{ $st==='sedang digunakan' ? 'aktif' : 'selesai' }}">{{ $st }}</span>
            </div>
          </div>
          <div class="barang-body" id="barang-body-{{ $b->id }}" style="display:none">
            <div class="barang-actions">
              <a href="/barang/{{ $b->id }}/edit" class="aksi-barang selesai">Edit</a>
              <a href="/barang/{{ $b->id }}/riwayat" class="aksi-barang sec">Riwayat</a>
              <form method="POST" action="/barang/{{ $b->id }}" onsubmit="return confirm('Hapus barang ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="aksi-barang rusak">Hapus</button>
              </form>
            </div>
          </div>
        </li>
      @endforeach
    </ul>
    </div>
    <div style="margin-top:10px">{{ $barang->links() }}</div>
  @endif
</div>
<script>
  function toggleBarang(id) {
    var body = document.getElementById('barang-body-' + id);
    var toggle = document.querySelector('[data-id="' + id + '"] .barang-toggle');
    var hidden = body.style.display === 'none';
    body.style.display = hidden ? 'block' : 'none';
    toggle.textContent = hidden ? '▾' : '▸';
    try {
      localStorage.setItem('gudang_barang_' + id, hidden ? '1' : '0');
    } catch (e) {}
  }

  document.querySelectorAll('[data-id]').forEach(function (li) {
    var id = li.getAttribute('data-id');
    try {
      var saved = localStorage.getItem('gudang_barang_' + id);
      if (saved === '1') {
        document.getElementById('barang-body-' + id).style.display = 'block';
        li.querySelector('.barang-toggle').textContent = '▾';
      }
    } catch (e) {}
  });
</script>

<script>
  var cariInput = document.querySelector('input[name="q"]');
  var cariHasil = document.getElementById('cari-hasil');
  var cariTimer = null;

  if (cariInput && cariHasil) {
    cariInput.addEventListener('input', function () {
      clearTimeout(cariTimer);
      var q = this.value.trim();
      cariHasil.classList.remove('show');
      if (q.length < 2) { return; }
      cariTimer = setTimeout(function () {
        fetch('/cari-barang?q=' + encodeURIComponent(q))
          .then(function (r) { return r.json(); })
          .then(function (data) {
            cariHasil.innerHTML = '';
            if (!data || data.length === 0) {
              cariHasil.innerHTML = '<div class="cari-empty">Tidak ditemukan</div>';
              cariHasil.classList.add('show');
              return;
            }
            data.forEach(function (b) {
              var div = document.createElement('div');
              div.className = 'cari-item';
              div.innerHTML =
                '<div class="cari-nama">' + escapeHtml(b.nama) + '</div>' +
                '<div class="cari-meta">Kode: ' + escapeHtml(b.kode_qr) +
                ' &middot; Kategori: ' + escapeHtml(b.kategori) +
                ' &middot; Baik: ' + b.stok_baik + ' / ' + b.stok_total +
                ' &middot; Lokasi: ' + escapeHtml(b.lokasi) + '</div>';
              div.onclick = function () {
                window.location.href = '/barang/' + b.id + '/edit';
              };
              cariHasil.appendChild(div);
            });
            cariHasil.classList.add('show');
          })
          .catch(function () {
            cariHasil.innerHTML = '<div class="cari-empty">Gagal memuat</div>';
            cariHasil.classList.add('show');
          });
      }, 250);
    });

    document.addEventListener('click', function (e) {
      if (!cariInput.contains(e.target) && !cariHasil.contains(e.target)) {
        cariHasil.classList.remove('show');
      }
    });
  }

  function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
    });
  }
</script>
@endsection

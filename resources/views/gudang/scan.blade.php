<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $b->nama_barang }}</title>
<script>
(function(){
  try {
    var t = localStorage.getItem('gudang_theme');
    if (t === 'dark' || t === 'light') {
      document.documentElement.dataset.theme = t;
      document.documentElement.style.colorScheme = t;
    }
  } catch (e) {}
})();
</script>
<style>
  :root{--bg:#f3f4f6;--card:#fff;--card-2:#f9fafb;--fg:#111827;--mut:#4b5563;--bd:#e5e7eb;--ok-bg:#e7f5ea;--ok:#1a7f37;--warn-bg:#fff4e0;--warn:#9a6700}
  :root[data-theme="dark"]{--bg:#0a0f1e;--card:#121a2c;--card-2:#182134;--fg:#e7ecf7;--mut:#93a0b8;--bd:#243049;--ok-bg:#0f2e22;--ok:#34d399;--warn-bg:#33260a;--warn:#fbbf24}
  @media (prefers-color-scheme: dark){:root:not([data-theme="light"]){--bg:#0a0f1e;--card:#121a2c;--card-2:#182134;--fg:#e7ecf7;--mut:#93a0b8;--bd:#243049;--ok-bg:#0f2e22;--ok:#34d399;--warn-bg:#33260a;--warn:#fbbf24}}
  body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:var(--bg);color:var(--fg);font-size:17px}
  .wrap{max-width:480px;margin:0 auto;padding:16px}
  .card{background:var(--card);border:1px solid var(--bd);border-radius:14px;padding:18px;margin-bottom:14px}
  h1{font-size:24px;margin:0 0 4px}
  .muted{color:var(--mut);font-size:15px}
  .big{font-size:40px;font-weight:800;line-height:1.1;margin:8px 0 2px}
  .badge{display:inline-block;padding:4px 12px;border-radius:999px;font-size:14px;font-weight:600;background:var(--ok-bg);color:var(--ok);margin-top:8px}
  .badge.keluar{background:var(--warn-bg);color:var(--warn)}
  .stok-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin:10px 0}
  .stok-box{background:var(--card-2);border:1px solid var(--bd);border-radius:10px;padding:8px;text-align:center}
  .stok-label{display:block;font-size:12px;color:var(--mut)}
  .stok-num{font-size:18px;font-weight:700}
  ul{margin:8px 0 0;padding-left:20px;line-height:1.7}
</style>
</head>
<body>
<div class="wrap">
  <div class="card">
    @if($b->foto)
      <img src="{{ asset('storage/'.$b->foto) }}" alt="Foto {{ $b->nama_barang }}"
           style="width:100%;max-height:240px;object-fit:cover;border-radius:12px;margin-bottom:12px">
    @endif
    <h1>{{ $b->nama_barang }}</h1>
    <div class="muted">{{ $b->lokasi ?: 'tanpa lokasi' }}</div>
    @if($b->ukuran)
      <div class="muted">Ukuran: <b>{{ $b->ukuran }}</b></div>
    @endif
    <div class="big">{{ $b->stok_total }}</div>

    {{-- Rincian kondisi stok --}}
    <div class="stok-grid">
      <div class="stok-box baik">
        <span class="stok-label">Stok Baik</span>
        <b class="stok-num">{{ $b->stok_baik }}</b>
      </div>
      <div class="stok-box ringan">
        <span class="stok-label">Rusak Ringan</span>
        <b class="stok-num">{{ $b->stok_rusak_ringan }}</b>
      </div>
      <div class="stok-box berat">
        <span class="stok-label">Rusak Berat</span>
        <b class="stok-num">{{ $b->stok_rusak_berat }}</b>
      </div>
    </div>

    <div><span class="badge {{ $b->statusPemakaian()==='sedang digunakan'?'keluar':'' }}">{{ $b->statusPemakaian() }}</span></div>
  </div>

  @if($b->statusPemakaian()==='sedang digunakan')
  <div class="card">
    <b>Sedang dibawa ke acara:</b>
    <ul>
      @foreach($acara as $a)
        <li>{{ $a->nama_acara }} — {{ $a->detailAcara->where('barang_id',$b->id)->sum('jumlah_keluar') }} unit</li>
      @endforeach
    </ul>
  </div>
  @endif
</div>
</body>
</html>
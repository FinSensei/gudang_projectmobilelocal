@extends('gudang.layout')

@section('content')
<style>
  .stok-jumps{display:flex;gap:8px;overflow-x:auto;-webkit-overflow-scrolling:touch;padding:2px 2px 10px;margin:0 0 6px;scrollbar-width:none}
  .stok-jumps::-webkit-scrollbar{display:none}
  .stok-jump{display:inline-flex;align-items:center;gap:6px;flex:0 0 auto;min-height:40px;padding:8px 12px;border-radius:999px;
    background:var(--card);border:1px solid var(--bd);color:var(--fg);text-decoration:none;font-size:13px;font-weight:600;
    box-shadow:var(--shadow-sm);touch-action:manipulation;white-space:nowrap}
  .stok-jump svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}
  .stok-jump.amber svg{color:var(--amber)}
  .stok-jump.green svg{color:var(--green)}
  .stok-jump.blue svg{color:var(--blue)}
  .stok-jump.red svg{color:var(--red)}
  .stok-jump:active{background:var(--card-3)}

  .stok-card{scroll-margin-top:calc(74px + env(safe-area-inset-top, 0px));position:relative}
  .stok-card.acc-amber{border-left:4px solid var(--amber)}
  .stok-card.acc-green{border-left:4px solid var(--green)}
  .stok-card.acc-blue{border-left:4px solid var(--blue)}
  .stok-card.acc-red{border-left:4px solid var(--red)}

  .sec-head{display:flex;align-items:flex-start;gap:12px;margin-bottom:10px}
  .sec-ic{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
  .sec-ic svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
  .sec-ic.amber{background:var(--amber-bg);color:var(--amber)}
  .sec-ic.green{background:var(--green-bg);color:var(--green)}
  .sec-ic.blue{background:var(--blue-bg);color:var(--blue)}
  .sec-ic.red{background:var(--red-bg);color:var(--red)}

  .sec-title-wrap{flex:1;min-width:0}
  .sec-title-row{display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap}
  .sec-title-row h2{margin:0}
  .sec-tag{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:999px;font-size:12px;font-weight:600;white-space:nowrap}
  .sec-tag.amber{background:var(--amber-bg);color:var(--amber)}
  .sec-tag.green{background:var(--green-bg);color:var(--green)}
  .sec-tag.blue{background:var(--blue-bg);color:var(--blue)}
  .sec-tag.red{background:var(--red-bg);color:var(--red)}

  .opname-card{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
  .opname-card .sec-head{margin-bottom:0;flex:1;min-width:210px}
  .opname-btn{flex-shrink:0}

  .btn-green{background:var(--green);color:#ffffff;box-shadow:0 6px 18px color-mix(in srgb,var(--green) 28%,transparent)}
  .btn-red-outline{background:var(--red-bg);color:var(--red);border:1px solid color-mix(in srgb,var(--red) 35%,transparent);box-shadow:none}
  :root[data-theme="dark"] .btn-green{color:#052e16}
  @media (prefers-color-scheme: dark){
    :root:not([data-theme="light"]) .btn-green{color:#052e16}
  }

  .sync-box{margin-top:14px;padding-top:12px;border-top:1px dashed var(--bd)}
  .sync-box summary{list-style:none;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:8px;
    font-size:14px;font-weight:600;color:var(--mut);padding:6px 2px;touch-action:manipulation}
  .sync-box summary::-webkit-details-marker{display:none}
  .sync-box[open] summary{color:var(--fg);margin-bottom:6px}
  .sync-box .sync-chev{font-size:12px;transition:transform .16s ease}
  .sync-box[open] .sync-chev{transform:rotate(90deg)}

  .item-row{background:var(--card-2);border:1px solid var(--bd);border-radius:var(--r-sm);padding:12px;margin-bottom:10px}
  .item-row-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px}
  .item-row-num{font-size:13px;font-weight:600;color:var(--mut)}
  .item-del{width:auto;min-height:36px;margin:0;padding:6px 12px;font-size:13px;border-radius:10px;
    background:var(--card);color:var(--red);border:1px solid var(--bd);box-shadow:none}
  .item-grid{display:grid;grid-template-columns:2fr 1fr 90px 1.3fr;gap:10px;align-items:end}
  .item-grid label{margin-top:2px}
  .item-grid input{margin-top:0}
  .item-grid input[type="file"]{padding:10px;font-size:14px}

  @media (max-width:480px){
    .opname-btn{width:100%;display:block;text-align:center;padding:12px 14px}
    .item-grid{grid-template-columns:1fr 1fr;gap:8px}
    .item-col-nama,.item-col-foto{grid-column:1 / -1}
  }
  @media (hover: hover) and (pointer: fine){
    .stok-jump:hover{border-color:color-mix(in srgb,var(--acc) 40%,var(--bd))}
    .item-del:hover{background:var(--red-bg);border-color:color-mix(in srgb,var(--red) 35%,var(--bd))}
  }
</style>

<div class="stok-jumps" aria-label="Navigasi cepat stok">
  <a href="#sec-opname" class="stok-jump amber">
    <svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12l2 2 4-4"/></svg>
    Opname
  </a>
  <a href="#sec-restock" class="stok-jump green">
    <svg viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/><path d="M9 16l3-3 3 3"/></svg>
    Tambah stok
  </a>
  <a href="#sec-baru" class="stok-jump blue">
    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="M12 8v8M8 12h8"/></svg>
    Barang baru
  </a>
  <a href="#sec-rusak" class="stok-jump red">
    <svg viewBox="0 0 24 24"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/></svg>
    Rusak / hilang
  </a>
</div>

<div id="sec-opname" class="card stok-card acc-amber opname-card">
  <div class="sec-head">
    <span class="sec-ic amber" aria-hidden="true">
      <svg viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12l2 2 4-4"/></svg>
    </span>
    <div class="sec-title-wrap">
      <div class="sec-title-row">
        <strong>Stock opname</strong>
        <span class="sec-tag amber">Audit fisik</span>
      </div>
      <div class="hint" style="margin:2px 0 0">Hitung barang fisik di gudang, lalu samakan dengan data sistem.</div>
    </div>
  </div>
  <a href="/opname" class="btn sm sec opname-btn">Mulai opname</a>
</div>

<div id="sec-restock" class="card stok-card acc-green">
  <div class="sec-head">
    <span class="sec-ic green" aria-hidden="true">
      <svg viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/><path d="M9 16l3-3 3 3"/></svg>
    </span>
    <div class="sec-title-wrap">
      <div class="sec-title-row">
        <h2>Tambah stok</h2>
        <span class="sec-tag green">Barang lama</span>
      </div>
      <p class="hint" style="margin:4px 0 0">Cari barang yang sudah ada lalu tambah jumlah stoknya.</p>
    </div>
  </div>

  <form method="POST" action="/restock">
    @csrf
    <label>Nama barang</label>
    <input id="cari_restock" list="barang_list" placeholder="Ketik nama barang yang sudah ada..." autocomplete="off">
    <datalist id="barang_list">
      @foreach($barang as $b)
        <option value="{{ $b->nama_barang }}"></option>
      @endforeach
    </datalist>
    <input type="hidden" name="barang_id" id="restock_id">

    <label>Jumlah tambahan</label>
    <input name="jumlah" type="number" inputmode="numeric" min="1" value="10" required>

    <button type="submit" class="btn-green">Tambah stok</button>
  </form>

  <details class="sync-box">
    <summary>
      <span>Perlu hitung ulang total stok? (Sinkronkan stok)</span>
      <span class="sync-chev">▸</span>
    </summary>
    <form method="POST" action="/stok/sinkron">
      @csrf
      <p class="hint" style="margin:4px 0 10px">
        Kalau angka <b>Total</b> terasa tidak cocok dengan jumlah baik + rusak + keluar,
        tekan tombol ini. Stok akan dihitung ulang dari komponennya.
      </p>
      <button type="submit" class="sec" style="margin-top:4px">Sinkronkan stok</button>
    </form>
  </details>
</div>

<div id="sec-baru" class="card stok-card acc-blue">
  <div class="sec-head">
    <span class="sec-ic blue" aria-hidden="true">
      <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="M12 8v8M8 12h8"/></svg>
    </span>
    <div class="sec-title-wrap">
      <div class="sec-title-row">
        <h2>Tambah barang baru</h2>
        <span class="sec-tag blue">Belum terdaftar</span>
      </div>
      <p class="hint" style="margin:4px 0 0">Daftarkan jenis barang baru sekaligus stok awalnya. Ukuran &amp; foto opsional.</p>
    </div>
  </div>

  <form method="POST" action="/barang" enctype="multipart/form-data" id="form-barang">
    @csrf
    <div id="rows"></div>
    <button type="button" class="sec" onclick="addRow()">+ Baris barang</button>
    <button type="submit">Simpan semua barang</button>
  </form>
</div>

<div id="sec-rusak" class="card stok-card acc-red">
  <div class="sec-head">
    <span class="sec-ic red" aria-hidden="true">
      <svg viewBox="0 0 24 24"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/></svg>
    </span>
    <div class="sec-title-wrap">
      <div class="sec-title-row">
        <h2>Tandai rusak atau hilang</h2>
        <span class="sec-tag red">Kurangi stok baik</span>
      </div>
      <p class="hint" style="margin:4px 0 0">Pilih jenisnya: <b>rusak</b> (barang masih ada, tapi tidak layak) atau <b>hilang</b> (barang tidak ada lagi).</p>
    </div>
  </div>

  <form method="POST" action="/rusak" id="form-rusak">
    @csrf
    <label>Nama barang</label>
    <input id="cari_rusak" list="barang_list2" placeholder="Ketik nama barang..." autocomplete="off">
    <datalist id="barang_list2">
      @foreach($barang as $b)
        <option value="{{ $b->nama_barang }}"></option>
      @endforeach
    </datalist>
    <input type="hidden" name="barang_id" id="rusak_id">

    <label>Jenis</label>
    <select name="jenis" id="jenis" onchange="gantiJenis()">
      <option value="rusak">Rusak — barang masih ada</option>
      <option value="hilang">Hilang — barang tidak ada lagi</option>
    </select>

    <label>Jumlah</label>
    <input name="jumlah" type="number" inputmode="numeric" min="1" value="1" required>

    <div id="blok-tingkat">
      <label>Tingkat kerusakan</label>
      <select name="tingkat">
        <option value="ringan">Rusak ringan — masih bisa dipakai/diperbaiki</option>
        <option value="berat">Rusak berat — tidak bisa dipakai</option>
      </select>
    </div>

    <p class="hint" id="info-jenis" style="display:none">
      Barang hilang akan <b>mengurangi total stok</b> (baik dan total sama-sama turun).
    </p>

    <label>Keterangan (opsional)</label>
    <input name="keterangan" maxlength="255" placeholder="mis. gagang patah, jatuh dari rak">
    <p class="hint">Dicatat di Log aktivitas supaya jelas sebabnya.</p>

    <button type="submit" class="btn-red-outline">Simpan catatan rusak / hilang</button>
  </form>
</div>

<script>
const barangMap = @json($barang->map(fn($b)=>['nama'=>$b->nama_barang,'id'=>$b->id])->values());

function setup(inpId, hidId){
  const inp = document.getElementById(inpId);
  const hid = document.getElementById(hidId);
  function sync(){
    const f = barangMap.find(x => x.nama.toLowerCase() === inp.value.trim().toLowerCase());
    hid.value = f ? f.id : '';
  }
  inp.addEventListener('input', sync);
  inp.addEventListener('change', sync);
}
setup('cari_restock','restock_id');
setup('cari_rusak','rusak_id');

// Hide/show blok tingkat sesuai jenis
window.gantiJenis = function () {
  const jenis = document.getElementById('jenis').value;
  const blok = document.getElementById('blok-tingkat');
  const info = document.getElementById('info-jenis');
  if (jenis === 'hilang') {
    blok.style.display = 'none';
    info.style.display = 'block';
  } else {
    blok.style.display = 'block';
    info.style.display = 'none';
  }
};
gantiJenis();

// Baris dinamis untuk tambah barang baru
function renumberRows() {
  document.querySelectorAll('#rows .item-row-num').forEach(function (el, i) {
    el.textContent = 'Barang #' + (i + 1);
  });
}

window.addRow = function () {
  const box = document.getElementById('rows');
  box.insertAdjacentHTML('beforeend',
    '<div class="item-row">' +
      '<div class="item-row-head">' +
        '<span class="item-row-num">Barang</span>' +
        '<button type="button" class="item-del" onclick="removeRow(this)">Hapus</button>' +
      '</div>' +
      '<div class="item-grid">' +
        '<div class="item-col-nama"><label>Nama barang</label>' +
          '<input name="nama[]" placeholder="mis. Sendok" required></div>' +
        '<div><label>Ukuran (opsional)</label>' +
          '<input name="ukuran[]" placeholder="mis. 21 cm"></div>' +
        '<div><label>Jumlah</label>' +
          '<input name="jumlah[]" type="number" inputmode="numeric" min="0" value="1" required></div>' +
        '<div class="item-col-foto"><label>Foto (opsional)</label>' +
          '<input name="foto[]" type="file" accept="image/*"></div>' +
      '</div>' +
    '</div>');
  renumberRows();
};

window.removeRow = function (btn) {
  const row = btn.closest('.item-row');
  if (row) row.remove();
  renumberRows();
};

addRow();
</script>
@endsection

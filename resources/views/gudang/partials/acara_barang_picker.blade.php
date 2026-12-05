@php
  $pickerPayload = collect($barangPayload)->values();
  $pickerInitial = collect($initialItems ?? [])->map(fn ($it) => [
    'barang_id' => $it['barang_id'] ?? null,
    'jumlah' => (int) ($it['jumlah'] ?? 1),
  ])->filter(fn ($it) => !empty($it['barang_id']))->values();
@endphp

<style>
  .acara-search-wrap{position:relative;margin-top:6px}
  .acara-search-box{position:relative;display:flex;align-items:center}
  .acara-search-ico{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--mut);pointer-events:none;flex-shrink:0}
  .acara-search-box input{margin:0;padding-left:42px;padding-right:48px;min-height:48px}
  .acara-clear-btn{position:absolute;right:4px;top:50%;transform:translateY(-50%);width:44px;height:44px;min-height:44px;margin:0;padding:0;border:0;border-radius:10px;background:transparent;color:var(--mut);display:none;align-items:center;justify-content:center;font-size:18px;font-weight:600;box-shadow:none;touch-action:manipulation}
  .acara-clear-btn.is-visible{display:inline-flex}
  .acara-search-list{position:absolute;left:0;right:0;top:calc(100% + 6px);background:var(--card);border:1px solid var(--bd);border-radius:var(--r-sm);box-shadow:var(--shadow);z-index:40;overflow:hidden}
  .acara-search-list[hidden]{display:none}
  .acara-search-head{display:flex;justify-content:space-between;align-items:center;padding:8px 14px;font-size:12.5px;color:var(--mut);background:var(--card-2);border-bottom:1px solid var(--bd)}
  .acara-search-scroll{max-height:300px;overflow-y:auto;-webkit-overflow-scrolling:touch}
  .acara-search-item{width:100%;margin:0;padding:11px 14px;min-height:52px;border:0;border-bottom:1px solid var(--bd);border-radius:0;background:transparent;color:var(--fg);text-align:left;display:flex;justify-content:space-between;align-items:center;gap:12px;box-shadow:none;touch-action:manipulation}
  .acara-search-item:last-child{border-bottom:0}
  .acara-search-item.is-active{background:var(--blue-bg)}
  .acara-search-main{min-width:0;flex:1}
  .acara-search-nama{display:block;font-size:15px;font-weight:600;line-height:1.35;color:var(--fg);word-break:break-word}
  .acara-search-nama mark{background:var(--amber-bg);color:var(--fg);padding:0 2px;border-radius:4px}
  .acara-search-meta{display:block;font-size:12.5px;color:var(--mut);margin-top:2px;line-height:1.35;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .acara-search-right{display:flex;flex-direction:column;align-items:flex-end;gap:4px;flex-shrink:0}
  .acara-stok-pill{font-size:12.5px;font-weight:600;color:var(--green);background:var(--green-bg);padding:3px 9px;border-radius:999px;white-space:nowrap}
  .acara-added-badge{font-size:11.5px;font-weight:600;color:var(--blue);background:var(--blue-bg);padding:2px 8px;border-radius:999px;white-space:nowrap}
  .acara-search-empty{padding:14px;font-size:14px;color:var(--mut);text-align:center}
  .acara-feedback{margin-top:8px;padding:9px 12px;border-radius:var(--r-sm);background:var(--amber-bg);color:var(--amber);font-size:13.5px;font-weight:500;display:none}
  .acara-feedback.is-visible{display:block}
  .acara-list-head{display:flex;justify-content:space-between;align-items:center;margin:16px 0 8px;gap:8px;flex-wrap:wrap}
  .acara-list-title{font-size:15px;font-weight:600;color:var(--fg)}
  .acara-list-sub{font-size:13px;color:var(--mut)}
  .acara-empty-box{margin-top:12px;padding:14px;border:1px dashed var(--bd);border-radius:var(--r-sm);color:var(--mut);font-size:14px;text-align:center;background:var(--card-2)}
  .acara-selected-card{padding:12px 14px;margin-top:10px}
  .acara-item-meta{display:block;font-size:12.5px;color:var(--mut);margin-top:2px}
  .acara-hapus-btn{width:auto;min-height:44px;padding:8px 14px;margin:0;font-size:13.5px;flex-shrink:0}
  .acara-qty-row{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:10px;flex-wrap:wrap}
  .qty-stepper{display:inline-flex;align-items:center;gap:6px}
  .qty-btn{width:44px;min-width:44px;height:44px;min-height:44px;margin:0;padding:0;border-radius:10px;border:1px solid var(--bd);background:var(--card);color:var(--fg);font-size:20px;font-weight:600;display:inline-flex;align-items:center;justify-content:center;box-shadow:none;touch-action:manipulation}
  .qty-input{width:76px;min-height:44px;margin:0;padding:6px 8px;text-align:center;font-weight:600}
  @media (hover: hover) and (pointer: fine){
    .acara-search-item:hover{background:var(--card-2)}
    .acara-clear-btn:hover{background:var(--card-2);color:var(--fg)}
    .qty-btn:hover{background:var(--card-2)}
  }
  @media (max-width: 520px){
    .acara-search-meta{white-space:normal}
    .acara-search-scroll{max-height:260px}
  }
</style>

<label for="cari">{{ $label ?? 'Cari & tambah barang yang dibawa' }}</label>
<div class="acara-search-wrap" id="cariWrap">
  <div class="acara-search-box">
    <svg class="acara-search-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
    </svg>
    <input id="cari" type="text" inputmode="search" placeholder="Ketik nama barang, kode QR, kategori, atau lokasi..." autocomplete="off" enterkeyhint="search" aria-autocomplete="list" aria-controls="cari-acara-hasil" aria-expanded="false">
    <button type="button" id="cari-clear" class="acara-clear-btn" aria-label="Bersihkan pencarian" onclick="clearSearch()">&times;</button>
  </div>
  <div id="cari-acara-hasil" class="acara-search-list" role="listbox" hidden></div>
</div>
<div id="cari-feedback" class="acara-feedback" role="status" aria-live="polite"></div>

<div id="list"></div>

<script>
const barangData = @json($pickerPayload);
const initialItems = @json($pickerInitial);
let selected = [];
let activeIdx = -1;
let currentMatches = [];
let feedbackTimer = null;

// Escape HTML — cegah XSS dari nama/atribut barang
function esc(s){
  return String(s).replace(/[&<>"']/g, function(c){
    return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
  });
}

function highlightMatch(text, query){
  const safeText = String(text || '');
  const q = String(query || '').trim();
  if(!q) return esc(safeText);
  const lower = safeText.toLowerCase();
  const idx = lower.indexOf(q.toLowerCase());
  if(idx === -1) return esc(safeText);
  return esc(safeText.slice(0, idx))
    + '<mark>' + esc(safeText.slice(idx, idx + q.length)) + '</mark>'
    + esc(safeText.slice(idx + q.length));
}

function showFeedback(msg){
  const el = document.getElementById('cari-feedback');
  el.textContent = msg;
  el.classList.add('is-visible');
  clearTimeout(feedbackTimer);
  feedbackTimer = setTimeout(function(){
    el.classList.remove('is-visible');
  }, 3000);
}

function formatMeta(b){
  const parts = [];
  if(b.kategori && b.kategori !== '-') parts.push(b.kategori);
  if(b.ukuran && b.ukuran !== 'N/A') parts.push(b.ukuran);
  if(b.lokasi && b.lokasi !== '-') parts.push('Lokasi: ' + b.lokasi);
  if(b.kode_qr) parts.push(b.kode_qr);
  return parts.join(' · ') || 'Stok siap pakai';
}

function getSelectedById(id){
  return selected.find(function(x){ return Number(x.id) === Number(id); });
}

function maxQtyOf(item){
  return typeof item.maks === 'number' ? item.maks : item.baik;
}

function stokLabelOf(item){
  const maks = maxQtyOf(item);
  if(maks > item.baik){
    return 'maks ' + maks + ' (gudang ' + item.baik + ')';
  }
  return 'stok baik ' + item.baik;
}

function closeDropdown(){
  const box = document.getElementById('cari-acara-hasil');
  const input = document.getElementById('cari');
  box.hidden = true;
  input.setAttribute('aria-expanded', 'false');
  activeIdx = -1;
}

function renderDropdown(open){
  const input = document.getElementById('cari');
  const box = document.getElementById('cari-acara-hasil');
  const clearBtn = document.getElementById('cari-clear');
  const q = input.value.trim();

  clearBtn.classList.toggle('is-visible', input.value.length > 0);
  if(!open){
    closeDropdown();
    return;
  }

  const ql = q.toLowerCase();
  const matched = ql === ''
    ? barangData.slice()
    : barangData.filter(function(b){
        return b.nama.toLowerCase().indexOf(ql) !== -1
          || (b.kode_qr && b.kode_qr.toLowerCase().indexOf(ql) !== -1)
          || (b.kategori && b.kategori.toLowerCase().indexOf(ql) !== -1)
          || (b.lokasi && b.lokasi.toLowerCase().indexOf(ql) !== -1)
          || (b.ukuran && b.ukuran.toLowerCase().indexOf(ql) !== -1);
      });

  const limit = ql === '' ? 15 : 25;
  currentMatches = matched.slice(0, limit);
  if(activeIdx >= currentMatches.length) activeIdx = currentMatches.length - 1;

  if(!currentMatches.length){
    box.innerHTML = '<div class="acara-search-empty">Tidak ada barang aktif yang cocok dengan "' + esc(q) + '".</div>';
    box.hidden = false;
    input.setAttribute('aria-expanded', 'true');
    return;
  }

  const headText = ql === ''
    ? 'Menampilkan ' + currentMatches.length + ' dari ' + matched.length + ' barang tersedia'
    : 'Ditemukan ' + matched.length + ' barang' + (matched.length > limit ? ' (tampil ' + limit + ')' : '');

  const rows = currentMatches.map(function(b, idx){
    const picked = getSelectedById(b.id);
    const activeCls = idx === activeIdx ? ' is-active' : '';
    const badge = picked ? '<span class="acara-added-badge">Di daftar (' + picked.jumlah + ')</span>' : '';
    const maks = maxQtyOf(b);
    const pillText = maks > b.baik ? 'Maks ' + maks : 'Baik ' + b.baik;
    return '<button type="button" class="acara-search-item' + activeCls + '" role="option" data-idx="' + idx + '" onclick="pickBarang(' + b.id + ')">'
      + '<span class="acara-search-main">'
      +   '<span class="acara-search-nama">' + highlightMatch(b.nama, q) + '</span>'
      +   '<span class="acara-search-meta">' + esc(formatMeta(b)) + '</span>'
      + '</span>'
      + '<span class="acara-search-right">'
      +   '<span class="acara-stok-pill">' + esc(pillText) + '</span>'
      +   badge
      + '</span>'
      + '</button>';
  }).join('');

  box.innerHTML = '<div class="acara-search-head"><span>' + esc(headText) + '</span><span>Ketuk untuk tambah</span></div>'
    + '<div class="acara-search-scroll">' + rows + '</div>';
  box.hidden = false;
  input.setAttribute('aria-expanded', 'true');
}

function pickBarang(id){
  const b = barangData.find(function(x){ return Number(x.id) === Number(id); });
  if(!b) return;

  const maks = maxQtyOf(b);
  const existing = getSelectedById(b.id);
  if(existing){
    if(existing.jumlah >= maks){
      showFeedback('Maksimal jumlah untuk ' + b.nama + ' (' + maks + ').');
    } else {
      existing.jumlah += 1;
    }
  } else {
    selected.push({
      id: b.id,
      nama: b.nama,
      ukuran: b.ukuran,
      lokasi: b.lokasi,
      jumlah: 1,
      baik: b.baik,
      maks: maks
    });
  }

  const input = document.getElementById('cari');
  input.value = '';
  document.getElementById('cari-clear').classList.remove('is-visible');
  closeDropdown();
  renderList();
}

function clearSearch(){
  const input = document.getElementById('cari');
  input.value = '';
  activeIdx = -1;
  renderDropdown(true);
  input.focus();
}

function renderList(){
  const list = document.getElementById('list');
  if(!selected.length){
    list.innerHTML = '<div class="acara-empty-box">Belum ada barang dipilih. Ketuk kolom cari di atas untuk menambahkan barang.</div>';
    return;
  }

  const totalUnit = selected.reduce(function(sum, it){ return sum + (parseInt(it.jumlah, 10) || 0); }, 0);
  const rows = selected.map(function(it, i){
    const maks = maxQtyOf(it);
    const meta = [];
    if(it.ukuran && it.ukuran !== 'N/A') meta.push(it.ukuran);
    if(it.lokasi && it.lokasi !== '-') meta.push(it.lokasi);
    const metaHtml = meta.length ? '<span class="acara-item-meta">' + esc(meta.join(' · ')) + '</span>' : '';

    return '<div class="item acara-selected-card">'
      + '<div class="top">'
      +   '<div><span class="acara-search-nama">' + esc(it.nama) + '</span>' + metaHtml + '</div>'
      +   '<button type="button" class="sec acara-hapus-btn" onclick="removeItem(' + i + ')">Hapus</button>'
      + '</div>'
      + '<div class="acara-qty-row">'
      +   '<div class="qty-stepper">'
      +     '<button type="button" class="qty-btn" aria-label="Kurangi jumlah" onclick="stepQty(' + i + ', -1)">&minus;</button>'
      +     '<input type="number" class="qty-input" min="1" max="' + maks + '" inputmode="numeric" value="' + it.jumlah + '" name="items[' + i + '][jumlah]" oninput="setQty(' + i + ', this)" onblur="syncQty(' + i + ', this)">'
      +     '<button type="button" class="qty-btn" aria-label="Tambah jumlah" onclick="stepQty(' + i + ', 1)">+</button>'
      +   '</div>'
      +   '<span class="green">' + esc(stokLabelOf(it)) + '</span>'
      + '</div>'
      + '<input type="hidden" name="items[' + i + '][barang_id]" value="' + it.id + '">'
      + '</div>';
  }).join('');

  list.innerHTML = '<div class="acara-list-head">'
    + '<span class="acara-list-title">Barang dibawa (' + selected.length + ' jenis)</span>'
    + '<span id="acara-total-unit" class="acara-list-sub">Total ' + totalUnit + ' unit</span>'
    + '</div>' + rows;
}

function updateTotalUnit(){
  const el = document.getElementById('acara-total-unit');
  if(!el) return;
  const totalUnit = selected.reduce(function(sum, it){ return sum + (parseInt(it.jumlah, 10) || 0); }, 0);
  el.textContent = 'Total ' + totalUnit + ' unit';
}

function stepQty(i, delta){
  const it = selected[i];
  if(!it) return;
  const maks = maxQtyOf(it);
  const next = (parseInt(it.jumlah, 10) || 1) + delta;
  if(next < 1) return;
  if(next > maks){
    showFeedback('Maksimal jumlah untuk ' + it.nama + ' (' + maks + ').');
    return;
  }
  it.jumlah = next;
  renderList();
}

function setQty(i, el){
  const it = selected[i];
  if(!it) return;
  const maks = maxQtyOf(it);
  const val = el.value;
  if(val === ''){ it.jumlah = 1; updateTotalUnit(); return; }
  let parsed = parseInt(val, 10);
  if(isNaN(parsed) || parsed < 1) parsed = 1;
  if(parsed > maks){
    parsed = maks;
    el.value = parsed;
    showFeedback('Jumlah ' + it.nama + ' disesuaikan ke batas maksimal (' + maks + ').');
  }
  it.jumlah = parsed;
  updateTotalUnit();
}

function syncQty(i, el){
  const it = selected[i];
  if(!it) return;
  const maks = maxQtyOf(it);
  let parsed = parseInt(el.value, 10);
  if(isNaN(parsed) || parsed < 1) parsed = 1;
  if(parsed > maks) parsed = maks;
  it.jumlah = parsed;
  el.value = parsed;
  updateTotalUnit();
}

function removeItem(i){
  selected.splice(i, 1);
  renderList();
}

(function initAcaraSearch(){
  const input = document.getElementById('cari');
  const wrap = document.getElementById('cariWrap');

  initialItems.forEach(function(it){
    const b = barangData.find(function(x){ return Number(x.id) === Number(it.barang_id); });
    if(!b || getSelectedById(b.id)) return;
    const maks = maxQtyOf(b);
    selected.push({
      id: b.id,
      nama: b.nama,
      ukuran: b.ukuran,
      lokasi: b.lokasi,
      jumlah: Math.max(1, Math.min(maks, parseInt(it.jumlah, 10) || 1)),
      baik: b.baik,
      maks: maks
    });
  });

  input.addEventListener('focus', function(){
    renderDropdown(true);
  });

  input.addEventListener('input', function(){
    activeIdx = 0;
    renderDropdown(true);
  });

  input.addEventListener('keydown', function(e){
    if(e.key === 'ArrowDown'){
      e.preventDefault();
      if(document.getElementById('cari-acara-hasil').hidden){
        renderDropdown(true);
        return;
      }
      if(currentMatches.length){
        activeIdx = (activeIdx + 1) % currentMatches.length;
        renderDropdown(true);
      }
    } else if(e.key === 'ArrowUp'){
      e.preventDefault();
      if(currentMatches.length){
        activeIdx = activeIdx <= 0 ? currentMatches.length - 1 : activeIdx - 1;
        renderDropdown(true);
      }
    } else if(e.key === 'Enter'){
      e.preventDefault();
      if(currentMatches.length){
        const chosen = currentMatches[activeIdx >= 0 ? activeIdx : 0];
        if(chosen) pickBarang(chosen.id);
      }
    } else if(e.key === 'Escape'){
      closeDropdown();
    }
  });

  document.addEventListener('click', function(e){
    if(!wrap.contains(e.target)){
      closeDropdown();
    }
  });

  renderList();
})();
</script>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, interactive-widget=resizes-content">
<meta name="theme-color" media="(prefers-color-scheme: light)" content="#f5f6fb">
<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#0a0f1e">
<meta name="color-scheme" content="light dark">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="Gudang">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="apple-touch-icon" href="/icon-192.png">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Gudang</title>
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
  :root{
    --bg:#f5f6fb; --bg-2:#eef1f8;
    --card:#ffffff; --card-2:#f7f8fc; --card-3:#eef1f7;
    --fg:#0f172a; --mut:#5b6577; --bd:#e4e8f0;
    --acc:#2563eb; --acc-2:#06b6d4; --acc-d:#1d4ed8; --acc-fg:#ffffff;
    --green:#0f9d58; --green-bg:#e6f7ee;
    --amber:#b7791f; --amber-bg:#fdf3e0;
    --red:#e11d48;  --red-bg:#ffe8ee;
    --blue:#2563eb; --blue-bg:#e6efff;
    --shadow:0 1px 2px rgba(16,24,40,.04),0 10px 30px rgba(16,24,40,.07);
    --shadow-sm:0 1px 2px rgba(16,24,40,.06);
    --r:18px; --r-sm:12px;
  }
  :root[data-theme="dark"]{
    --bg:#0a0f1e; --bg-2:#0e1526;
    --card:#121a2c; --card-2:#182134; --card-3:#1e2a41;
    --fg:#e7ecf7; --mut:#93a0b8; --bd:#243049;
    --acc:#60a5fa; --acc-2:#22d3ee; --acc-d:#3b82f6; --acc-fg:#0a0f1e;
    --green:#34d399; --green-bg:#0f2e22;
    --amber:#fbbf24; --amber-bg:#33260a;
    --red:#fb7185;  --red-bg:#3a1220;
    --blue:#60a5fa; --blue-bg:#122340;
    --shadow:0 1px 2px rgba(0,0,0,.35),0 14px 34px rgba(0,0,0,.45);
    --shadow-sm:0 1px 2px rgba(0,0,0,.45);
  }
  @media (prefers-color-scheme: dark){
    :root:not([data-theme="light"]){
      --bg:#0a0f1e; --bg-2:#0e1526;
      --card:#121a2c; --card-2:#182134; --card-3:#1e2a41;
      --fg:#e7ecf7; --mut:#93a0b8; --bd:#243049;
      --acc:#60a5fa; --acc-2:#22d3ee; --acc-d:#3b82f6; --acc-fg:#0a0f1e;
      --green:#34d399; --green-bg:#0f2e22;
      --amber:#fbbf24; --amber-bg:#33260a;
      --red:#fb7185;  --red-bg:#3a1220;
      --blue:#60a5fa; --blue-bg:#122340;
      --shadow:0 1px 2px rgba(0,0,0,.35),0 14px 34px rgba(0,0,0,.45);
      --shadow-sm:0 1px 2px rgba(0,0,0,.45);
    }
  }
  *{box-sizing:border-box}

  /* ===== mobile-native: platform layer ===== */
  html{
    -webkit-tap-highlight-color: transparent;
    -webkit-text-size-adjust: 100%;
    overscroll-behavior: none;
  }
  body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
    background:var(--bg);
    background-image:radial-gradient(1200px 600px at 100% -10%,var(--bg-2),transparent 60%),
                     radial-gradient(900px 500px at -10% 0%,var(--bg-2),transparent 55%);
    background-attachment:fixed;
    color:var(--fg);font-size:17px;line-height:1.5;
    overscroll-behavior:none;-webkit-font-smoothing:antialiased;text-rendering:optimizeLegibility}

  input,select,textarea{font-size:16px}
  button,a,[role="button"],.btn{touch-action: manipulation}
  button,[role="button"],.btn,.tab,.chip{
    user-select:none;-webkit-user-select:none;-webkit-touch-callout:none;
  }

  .wrap{max-width:680px;margin:0 auto;padding:16px;
    padding-left:calc(16px + env(safe-area-inset-left, 0px));
    padding-right:calc(16px + env(safe-area-inset-right, 0px))}

  header{display:flex;align-items:center;gap:10px;padding:14px 16px;background:var(--card);
    border-bottom:1px solid var(--bd);position:sticky;top:0;z-index:10;
    padding-top:calc(14px + env(safe-area-inset-top, 0px))}
  @supports (backdrop-filter: blur(1px)){
    header{background:color-mix(in srgb,var(--card) 82%,transparent);
      backdrop-filter:saturate(1.5) blur(12px);-webkit-backdrop-filter:saturate(1.5) blur(12px)}
  }
  header .title{font-weight:600;font-size:19px;letter-spacing:-.02em;
    background:linear-gradient(135deg,var(--acc),var(--acc-2));
    -webkit-background-clip:text;background-clip:text;color:transparent}

  nav{display:grid;grid-template-columns:repeat(5,1fr);gap:6px;margin:14px 0}
  nav a{min-height:52px;display:flex;align-items:center;justify-content:center;text-align:center;
    text-decoration:none;color:var(--fg);background:var(--card);border:1px solid var(--bd);
    border-radius:var(--r-sm);padding:10px 4px;font-size:13px;font-weight:600;
    box-shadow:var(--shadow-sm);transition:transform .12s ease,background-color .16s ease,color .16s ease,border-color .16s ease}
  nav a:active{background:linear-gradient(135deg,var(--acc),var(--acc-2));color:var(--acc-fg);border-color:transparent;transform:scale(.97)}
  .nav-ic{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}
  nav.desktop-nav a.is-active{background:var(--blue-bg);color:var(--blue);border-color:color-mix(in srgb,var(--acc) 45%,var(--bd))}
  .nav-label{font-size:13px;font-weight:600;color:var(--mut);margin:18px 0 8px;text-transform:uppercase;letter-spacing:.04em}
  .aksi-barang{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-width:64px;padding:7px 12px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;cursor:pointer;border:0}
  .aksi-barang.selesai{background:var(--green-bg);color:var(--green)}
  .aksi-barang.rusak{background:var(--red-bg);color:var(--red)}
  .aksi-barang.sec{background:var(--card);color:var(--fg);border:1px solid var(--bd)}
  nav.nav-quiet{grid-template-columns:repeat(2,2fr);gap:8px;margin:0 0 16px}
  nav.nav-quiet a{min-height:64px;display:flex;flex-direction:column;align-items:center;justify-content:center;
    text-align:center;text-decoration:none;color:var(--fg);background:var(--card);border:1px solid var(--bd);
    border-radius:var(--r-sm);font-size:13px;font-weight:600;box-shadow:var(--shadow-sm)}
  nav.nav-quiet a:active{background:var(--card-3)}
  @media (min-width:481px){
    nav.nav-main{position:sticky;top:64px;z-index:9;margin:10px 0 12px;padding:6px 0;background:var(--bg)}
    @supports (backdrop-filter: blur(1px)){
      nav.nav-main{background:color-mix(in srgb,var(--bg) 86%,transparent);
        backdrop-filter:saturate(1.4) blur(10px);-webkit-backdrop-filter:saturate(1.4) blur(10px)}
    }
    nav.nav-main a{min-height:44px;flex-direction:row;gap:7px;padding:8px 10px}
    nav.nav-quiet{grid-template-columns:repeat(auto-fit,minmax(110px,1fr))}
    nav.nav-quiet a{min-height:46px;flex-direction:row;gap:7px;padding:8px 10px}
  }

  .card{background:var(--card);border:1px solid var(--bd);border-radius:var(--r);padding:18px;margin-bottom:14px;box-shadow:var(--shadow)}
  .card.amber{border-color:var(--amber)}
  .amber-text{color:var(--amber)}
  .card h2{margin:0 0 12px;font-size:18px;font-weight:600;letter-spacing:-.01em}
  label{font-size:14px;color:var(--fg);display:block;margin:12px 0 6px;font-weight:600}
  input,select{width:100%;padding:12px;border:1px solid var(--bd);border-radius:var(--r-sm);font-size:16px;background:var(--card);color:var(--fg);min-height:50px;transition:border-color .15s ease,box-shadow .15s ease}
  input:focus,select:focus{outline:none;border-color:var(--acc);box-shadow:0 0 0 3px color-mix(in srgb,var(--acc) 22%,transparent)}
  button,.btn{background:linear-gradient(135deg,var(--acc),var(--acc-2));color:var(--acc-fg);border:0;border-radius:var(--r-sm);padding:15px 16px;
    font-size:16px;font-weight:600;cursor:pointer;width:100%;margin-top:12px;min-height:54px;box-shadow:0 6px 18px color-mix(in srgb,var(--acc) 30%,transparent)}
  button.sec,.btn.sec{background:var(--card);color:var(--fg);border:1px solid var(--bd);box-shadow:var(--shadow-sm)}
  button:active{background:var(--acc-d)}
  .msg{padding:13px 15px;border-radius:var(--r-sm);margin-bottom:12px;font-size:15px;font-weight:600;border:1px solid transparent}
  .msg.ok{background:var(--green-bg);color:var(--green)}
  .msg.err{background:var(--red-bg);color:var(--red)}
  .list{list-style:none;padding:0;margin:0}
  .list li{padding:14px 0;border-bottom:1px solid var(--bd);display:flex;justify-content:space-between;align-items:center;gap:12px}
  .list li:last-child{border-bottom:0}
  .scroll{max-height:58vh;overflow-y:auto;-webkit-overflow-scrolling:touch;padding-right:4px;overscroll-behavior:contain}
  .muted{color:var(--mut);font-size:14px}
  .green{color:var(--green);font-weight:600}
  .amber{color:var(--amber);font-weight:600}
  .red{color:var(--red);font-weight:600}
  .badge{display:inline-block;padding:4px 11px;border-radius:999px;font-size:13px;font-weight:600}
  .badge.aktif{background:var(--amber-bg);color:var(--amber)}
  .badge.selesai{background:var(--green-bg);color:var(--green)}
  .badge.rusak{background:var(--red-bg);color:var(--red)}
  .angka{font-size:34px;font-weight:600;line-height:1;font-variant-numeric:tabular-nums;letter-spacing:-.02em}
  .item{border:1px solid var(--bd);border-radius:var(--r-sm);padding:14px;margin:10px 0;background:var(--card);box-shadow:var(--shadow-sm)}
  .item .top{display:flex;justify-content:space-between;align-items:center;font-size:16px;font-weight:600}
  table{width:100%;border-collapse:collapse;font-size:16px}
  th,td{text-align:left;padding:11px 8px;border-bottom:1px solid var(--bd)}
  th{color:var(--mut);font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.04em}
  tbody tr{transition:background-color .14s ease}
  .hint{font-size:15px;color:var(--mut);margin:6px 0 10px;line-height:1.55}
  .hint-sm{font-size:13px;color:var(--mut);margin:4px 0 6px;line-height:1.45}
  .quick{display:grid;gap:10px;margin-bottom:14px}
  .quick a{display:flex;align-items:center;gap:14px;padding:14px 16px;border-radius:var(--r);background:var(--card);
    border:1px solid var(--bd);text-decoration:none;color:var(--fg);font-size:18px;font-weight:600;min-height:64px;box-shadow:var(--shadow-sm)}
  .quick a:active{background:var(--card-3)}
  .qa-ic{width:46px;height:46px;border-radius:var(--r-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0}
  .qa-ic svg{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:2}
  .qa-green .qa-ic{background:var(--green-bg);color:var(--green)}
  .qa-blue .qa-ic{background:var(--blue-bg);color:var(--blue)}
  .qa-amber .qa-ic{background:var(--amber-bg);color:var(--amber)}
  .stat{display:flex;gap:10px;margin-bottom:14px;flex-wrap:wrap}
  .stat .box{flex:1;min-width:120px;border:1px solid var(--bd);border-radius:var(--r);padding:16px;text-align:center;background:var(--card);box-shadow:var(--shadow-sm)}
  .stat .box .n{font-size:32px;font-weight:600;line-height:1.1;font-variant-numeric:tabular-nums;letter-spacing:-.02em}
  .stat .box .l{font-size:13px;color:var(--mut)}
  .stat .box.blue{background:var(--blue-bg);border-color:transparent}
  .stat .box.blue .n{color:var(--blue)}
  .stat .box.amber{background:var(--amber-bg);border-color:transparent}
  .stat .box.amber .n{color:var(--amber)}
  a.back{display:block;text-align:center;margin-top:14px;font-size:16px;color:var(--mut);text-decoration:none}
  .card-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:2px}
  .card-head h2{margin:0}
  .btn.sm{width:auto;min-height:0;padding:9px 14px;margin:0;font-size:14px;display:inline-block;text-align:center;white-space:nowrap;box-shadow:none}
  .btn.sm.sec{background:var(--card);color:var(--fg);border:1px solid var(--bd)}
  a.btn{display:block;text-align:center}
  .table-scroll{overflow:auto;max-height:42vh;-webkit-overflow-scrolling:touch;margin-top:8px;border:1px solid var(--bd);border-radius:var(--r-sm);
    overscroll-behavior:contain}
  .table-scroll table{width:100%;min-width:0;table-layout:fixed;margin:0}
  .table-scroll th,.table-scroll td{padding:8px 6px;font-size:14px;overflow-wrap:break-word;word-wrap:break-word}
  .table-scroll.fit th:first-child,.table-scroll.fit td:first-child{width:72%}
  .table-scroll.fit th:last-child,.table-scroll.fit td:last-child{width:28%;text-align:right}
  .table-scroll.cols5 th:nth-child(1),.table-scroll.cols5 td:nth-child(1){width:30%}
  .table-scroll.cols5 th:nth-child(2),.table-scroll.cols5 td:nth-child(2){width:15%}
  .table-scroll.cols5 th:nth-child(3),.table-scroll.cols5 td:nth-child(3){width:18%}
  .table-scroll.cols5 th:nth-child(4),.table-scroll.cols5 td:nth-child(4){width:15%}
  .table-scroll.cols5 th:nth-child(5),.table-scroll.cols5 td:nth-child(5){width:22%}
  td.hi{color:var(--red);font-weight:600}
  .row-actions{display:flex;gap:8px;margin-top:10px;flex-wrap:wrap}
  .row-actions .btn{margin-top:0}
  .row{display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end}
  .row > *{min-width:0}
  .row input,.row select,.row button{margin-top:0}

  .baik-input{background:var(--card-2);font-weight:600;color:var(--fg)}
  .baik-info{font-size:13px}
  .retur-row{border:1px solid var(--bd);border-radius:var(--r-sm);padding:10px;margin-top:8px;background:var(--card-2)}
  .retur-nama{display:flex;justify-content:space-between;gap:8px;font-size:15px}
  .baik-hitung{display:flex;align-items:baseline;gap:8px;margin-top:8px;padding-top:8px;border-top:1px dashed var(--bd)}
  .baik-hitung span{font-size:13px;color:var(--mut)}
  .baik-hitung b{font-size:22px;font-weight:600;color:var(--green)}
  .baik-hitung .muted{font-size:12px}

  .stok-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(84px,1fr));gap:8px;margin-top:10px}
  .stok-box{background:var(--card-2);border:1px solid var(--bd);border-radius:var(--r-sm);padding:10px 6px;text-align:center}
  .stok-label{display:block;font-size:12px;color:var(--mut);margin-bottom:2px;line-height:1.2}
  .stok-num{font-size:20px;font-weight:600}
  .stok-box.baik .stok-num{color:var(--green)}
  .stok-box.ringan .stok-num{color:var(--amber)}
  .stok-box.berat .stok-num{color:var(--red)}
  .stok-box.keluar .stok-num{color:var(--blue)}

  /* ================= Animasi ringan ================= */
  @keyframes gudangFadeUp{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}
  @keyframes gudangPop{from{opacity:0;transform:scale(.96)}to{opacity:1;transform:none}}
  .wrap{animation:gudangFadeUp .28s cubic-bezier(.22,1,.36,1) both}
  button,.btn{transition:transform .12s ease, box-shadow .18s ease, background-color .18s ease, border-color .18s ease, filter .18s ease}
  button:active,.btn:active{transform:scale(.97)}
  button:focus-visible,.btn:focus-visible,input:focus-visible,select:focus-visible{
    outline:2px solid var(--acc);outline-offset:2px;
  }
  .item{transition:box-shadow .18s ease, border-color .18s ease}

  /* SEMUA :hover di dalam sini — kalau tidak, hover "nyangkut" setelah tap di HP */
  @media (hover: hover) and (pointer: fine){
    button:hover,.btn:hover{filter:brightness(1.05)}
    nav a:hover{background:var(--card-3);border-color:color-mix(in srgb,var(--acc) 35%,var(--bd))}
    .item:hover{border-color:color-mix(in srgb,var(--acc) 30%,var(--bd));box-shadow:var(--shadow)}
    tbody tr:hover{background:var(--card-2)}
    .quick a:hover{border-color:color-mix(in srgb,var(--acc) 35%,var(--bd));box-shadow:var(--shadow)}
  }

  .badge,.hi{animation:gudangPop .2s ease both}

  /* form pengembalian di HP: susun 4 input vertikal agar tidak berdempet */
  @media (max-width: 480px) {
    .retur-row .row{flex-direction:column;align-items:stretch;gap:4px}
    .retur-row .row > div{min-width:0 !important;width:100% !important;margin-bottom:0}
    .retur-row .row label{font-size:13px;margin-bottom:2px;display:block}
    .retur-row .baik-input,.retur-row input[data-role]{font-size:16px;padding:10px}
  }

  .barang-head{cursor:pointer;display:flex;flex-direction:column;gap:6px}
  .barang-head:active{background:var(--card-3);border-radius:8px}
  .barang-toggle{font-size:12px;line-height:1}
  .barang-body{border-top:1px solid var(--bd);margin-top:6px;padding-top:8px;animation:gudangFadeUp .2s ease both}
  .retur-head{cursor:pointer;display:flex;flex-direction:column;gap:6px;padding:8px 10px;border:1px solid var(--bd);border-radius:var(--r-sm);background:var(--card-2);margin-bottom:8px}
  .retur-head:active{background:var(--card-3)}
  .retur-toggle{font-size:12px;line-height:1}
  .retur-body{border-top:1px solid var(--bd);margin-top:6px;padding-top:8px;animation:gudangFadeUp .2s ease both}
  .retur-inputs{display:flex;flex-direction:column;gap:6px}
  .retur-input{width:100%}
  .retur-input label{font-size:13px;color:var(--mut);margin-bottom:2px;display:block}
  .retur-input input{font-size:16px;padding:10px;border:1px solid var(--bd);border-radius:8px;width:100%;background:var(--card);color:var(--fg)}

  @media (min-width: 481px){
    .retur-inputs{flex-direction:row;flex-wrap:wrap;gap:8px}
    .retur-input{flex:1;min-width:0}
    .retur-input input{width:100%}
  }

  @media (prefers-reduced-motion: reduce){
    *,*::before,*::after{
      animation-duration:.001ms !important;
      animation-iteration-count:1 !important;
      transition-duration:.001ms !important;
    }
  }

  /* ===== Navigasi: desktop grid atas, HP bottom tab bar ===== */
  .tabbar{display:none}
  .more{display:none}
  @media (max-width:480px){
    .wrap{padding-bottom:calc(80px + env(safe-area-inset-bottom, 0px))}
    .desktop-nav{display:none !important}
    .tabbar{display:grid;grid-template-columns:repeat(6,1fr);position:fixed;left:0;right:0;bottom:0;z-index:30;
      background:var(--card);
      -webkit-backdrop-filter:saturate(1.5) blur(12px);backdrop-filter:saturate(1.5) blur(12px);
      border-top:1px solid var(--bd);padding-bottom:env(safe-area-inset-bottom, 0px)}
    .tabbar a{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;
      min-height:58px;font-size:11px;font-weight:600;color:var(--mut);text-decoration:none;padding:6px 2px;
      transition:color .15s ease,background-color .15s ease}
    .tabbar a:active{background:var(--card-3)}
    .tb-ic{font-size:20px;line-height:1}
    .more{position:static;display:block}
    .more > summary{list-style:none;cursor:pointer;background:transparent;border:0;border-radius:0;
      padding:6px 2px;min-height:58px;font-size:11px;font-weight:600;color:var(--mut);
      display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;box-shadow:none}
    .more > summary::-webkit-details-marker{display:none}
    .more[open] > summary{color:var(--acc)}
    .more .panel{position:fixed;left:12px;right:12px;bottom:calc(64px + env(safe-area-inset-bottom, 0px));
      background:var(--card);border:1px solid var(--bd);border-radius:14px;box-shadow:var(--shadow);
      padding:6px;display:grid;gap:2px;z-index:31}
    .more .panel a{padding:14px;border-radius:10px;font-size:15px;font-weight:600;color:var(--fg);text-decoration:none}
    .more .panel a:active{background:var(--card-3)}
  }

  /* ===== Rapikan: bar menempel penuh ke dasar layar ===== */
  @media (max-width:480px){
    .tabbar{left:0;right:0;bottom:0;width:100%;margin:0;
      border-radius:16px 16px 0 0;
      padding-left:env(safe-area-inset-left, 0px);
      padding-right:env(safe-area-inset-right, 0px);
      box-shadow:0 -6px 20px rgba(0,0,0,.06)}
    .more:not([open]) .panel{display:none !important}
    .wrap{padding-bottom:calc(72px + env(safe-area-inset-bottom, 0px))}
  }
  .theme-switch{display:inline-flex;align-items:center;gap:6px;width:auto;min-height:36px;margin:0;padding:4px 8px 4px 5px;
    border-radius:999px;background:var(--card-2);color:var(--fg);border:1px solid var(--bd);box-shadow:none;
    font-size:12px;font-weight:600;line-height:1}
  .theme-switch:active{background:var(--card-3)}
  .theme-track{position:relative;width:36px;height:20px;border-radius:999px;background:var(--bd);flex-shrink:0;
    transition:background-color .18s ease}
  .theme-thumb{position:absolute;top:2px;left:2px;width:16px;height:16px;border-radius:50%;background:var(--card);
    display:flex;align-items:center;justify-content:center;box-shadow:var(--shadow-sm);
    transition:transform .18s ease, background-color .18s ease}
  .theme-thumb svg{width:11px;height:11px;stroke:currentColor;fill:none;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
  .theme-switch .ic-moon{display:none}
  .theme-switch[aria-checked="true"] .theme-track{background:var(--acc)}
  .theme-switch[aria-checked="true"] .theme-thumb{transform:translateX(16px);background:var(--acc-fg);color:var(--acc)}
  .theme-switch[aria-checked="true"] .ic-sun{display:none}
  .theme-switch[aria-checked="true"] .ic-moon{display:block}
  @media (hover: hover) and (pointer: fine){
    .theme-switch:hover{border-color:color-mix(in srgb,var(--acc) 45%,var(--bd));filter:none}
  }
  @media (max-width:380px){
    .theme-label{display:none}
  }
</style>
</head>
<body>
<header>
  <span class="title">Gudang</span>
  <div style="margin-left:auto;display:flex;align-items:center;gap:8px">
    <button type="button" id="theme-switch" class="theme-switch" role="switch" aria-checked="false" aria-label="Ganti tema gelap atau terang">
      <span class="theme-track" aria-hidden="true">
        <span class="theme-thumb">
          <svg class="ic-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
          <svg class="ic-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </span>
      </span>
      <span class="theme-label" id="theme-label">Terang</span>
    </button>
    @auth
      @if(auth()->user()->role === 'admin')
      @endif
      <span style="font-size:13px;color:var(--mut)">{{ auth()->user()->name }}</span>
      <form method="POST" action="/logout" style="margin:0">
        @csrf
        <button type="submit" class="sec" style="min-height:36px;margin:0;width:auto;padding:8px 12px;font-size:13px">Keluar</button>
      </form>
    @endauth
  </div>
</header>
<script>
(function(){
  var btn = document.getElementById('theme-switch');
  var lbl = document.getElementById('theme-label');
  if (!btn) return;
  var mq = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
  function currentTheme() {
    var d = document.documentElement.dataset.theme;
    if (d === 'dark' || d === 'light') return d;
    return (mq && mq.matches) ? 'dark' : 'light';
  }
  function sync(theme) {
    var isDark = theme === 'dark';
    btn.setAttribute('aria-checked', isDark ? 'true' : 'false');
    if (lbl) lbl.textContent = isDark ? 'Gelap' : 'Terang';
  }
  sync(currentTheme());
  btn.addEventListener('click', function () {
    var next = currentTheme() === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = next;
    document.documentElement.style.colorScheme = next;
    try { localStorage.setItem('gudang_theme', next); } catch (e) {}
    sync(next);
  });
  if (mq && mq.addEventListener) {
    mq.addEventListener('change', function () {
      if (!document.documentElement.dataset.theme) sync(currentTheme());
    });
  }
})();
</script>
<div class="wrap">
  @if(session('ok'))<div class="msg ok">{{ session('ok') }}</div>@endif
  @if(session('err'))<div class="msg err">{{ session('err') }}</div>@endif
  @if($errors->any())<div class="msg err">{{ $errors->first() }}</div>@endif

  @auth
    @if(auth()->user()->role === 'admin')
      <nav class="desktop-nav nav-main">
        <a href="/" class="{{ request()->is('/') || request()->is('barang*') ? 'is-active' : '' }}">
          <svg class="nav-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V20h14V9.5"/></svg>Beranda
        </a>
        <a href="/acara" class="{{ request()->is('acara*') ? 'is-active' : '' }}">
          <svg class="nav-ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/></svg>Acara
        </a>
        <a href="/proses" class="{{ request()->is('proses*') ? 'is-active' : '' }}">
          <svg class="nav-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/></svg>Proses
        </a>
        <a href="/riwayat" class="{{ request()->is('riwayat*') || request()->is('pengembalian*') ? 'is-active' : '' }}">
          <svg class="nav-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 14 4 9l5-5"/><path d="M4 9h11a5 5 0 0 1 0 10h-3"/></svg>Kembali
        </a>
        <a href="/restock" class="{{ request()->is('restock*') || request()->is('opname*') ? 'is-active' : '' }}">
          <svg class="nav-ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="M12 8v8M8 12h8"/></svg>Stok
        </a>
      </nav>
      <p class="nav-label desktop-nav">Lainnya</p>
      <nav class="nav-quiet desktop-nav">
        <a href="/kategori" class="{{ request()->is('kategori*') ? 'is-active' : '' }}">
          <svg class="nav-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><path d="M7 7h.01"/></svg>Kategori
        </a>
        <a href="/users" class="{{ request()->is('users*') ? 'is-active' : '' }}">
          <svg class="nav-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Pengguna
        </a>
        <a href="/log" class="{{ request()->is('log*') ? 'is-active' : '' }}">
          <svg class="nav-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg>Log
        </a>
        <a href="/qr" class="{{ request()->is('qr*') || request()->is('scan*') ? 'is-active' : '' }}">
          <svg class="nav-ic" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM18 18h3v3h-3z"/></svg>QR
        </a>
        <a href="/laporan/bulanan" class="{{ request()->is('laporan/bulanan*') ? 'is-active' : '' }}">
          <svg class="nav-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 14v3M12 10v7M17 6v11"/></svg>Bulanan
        </a>
      </nav>
    @endif
  @endauth

  @yield('content')
</div>
  @auth
    @if(auth()->user()->role === 'admin')
      <nav class="tabbar">
        <a href="/"><span class="tb-ic">🏠</span>Beranda</a>
        <a href="/acara"><span class="tb-ic">📅</span>Acara</a>
        <a href="/proses"><span class="tb-ic">📦</span>Proses</a>
        <a href="/riwayat"><span class="tb-ic">↩️</span>Kembali</a>
        <a href="/restock"><span class="tb-ic">➕</span>Stok</a>
        <details class="more">
          <summary><span class="tb-ic">⋯</span>Lainnya</summary>
          <div class="panel">
            <a href="/laporan/bulanan">Rekap Bulanan</a>
            <a href="/kategori">Kategori</a>
            <a href="/users">Pengguna</a>
            <a href="/log">Log</a>
            <a href="/qr">QR</a>
          </div>
        </details>
      </nav>
    @endif
  @endauth
</body>
</html>
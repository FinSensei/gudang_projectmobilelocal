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
<title>Masuk</title>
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
    --bg:#f5f6fb; --card:#ffffff; --card-2:#f7f8fc; --ink:#0f172a; --mut:#5b6577; --bd:#e4e8f0;
    --acc:#2563eb; --acc-2:#06b6d4; --acc-d:#1d4ed8; --acc-fg:#ffffff;
    --green:#0f9d58; --green-bg:#e6f7ee; --red:#e11d48; --red-bg:#ffe8ee;
    --shadow:0 12px 40px rgba(16,24,40,.10);
  }
  :root[data-theme="dark"]{
    --bg:#0a0f1e; --card:#121a2c; --card-2:#182134; --ink:#e7ecf7; --mut:#93a0b8; --bd:#243049;
    --acc:#60a5fa; --acc-2:#22d3ee; --acc-d:#3b82f6; --acc-fg:#0a0f1e;
    --green:#34d399; --green-bg:#0f2e22; --red:#fb7185; --red-bg:#3a1220;
    --shadow:0 18px 50px rgba(0,0,0,.5);
  }
  @media (prefers-color-scheme: dark){
    :root:not([data-theme="light"]){
      --bg:#0a0f1e; --card:#121a2c; --card-2:#182134; --ink:#e7ecf7; --mut:#93a0b8; --bd:#243049;
      --acc:#60a5fa; --acc-2:#22d3ee; --acc-d:#3b82f6; --acc-fg:#0a0f1e;
      --green:#34d399; --green-bg:#0f2e22; --red:#fb7185; --red-bg:#3a1220;
      --shadow:0 18px 50px rgba(0,0,0,.5);
    }
  }
  *{box-sizing:border-box}
  html{
    -webkit-tap-highlight-color: transparent;
    -webkit-text-size-adjust:100%;
    overscroll-behavior:none;
  }
  body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
    background:var(--bg);
    background-image:
      radial-gradient(600px 400px at 15% 0%, color-mix(in srgb,var(--acc) 16%,transparent), transparent 60%),
      radial-gradient(500px 380px at 100% 100%, color-mix(in srgb,var(--acc-2) 16%,transparent), transparent 60%);
    background-attachment:fixed;
    color:var(--ink);font-size:16px;line-height:1.5;
    display:flex;align-items:center;justify-content:center;
    min-height:100vh;min-height:100svh;
    padding:20px;
    padding-top:calc(20px + env(safe-area-inset-top, 0px));
    padding-bottom:calc(20px + env(safe-area-inset-bottom, 0px));
    -webkit-font-smoothing:antialiased;
  }
  .card{position:relative;width:100%;max-width:400px;background:var(--card);
    border:1px solid var(--bd);border-radius:22px;padding:30px 26px;box-shadow:var(--shadow);
    animation:cardIn .34s cubic-bezier(.22,1,.36,1) both}
  @keyframes cardIn{from{opacity:0;transform:translateY(12px) scale(.985)}to{opacity:1;transform:none}}

  .brand{width:58px;height:58px;border-radius:16px;display:flex;align-items:center;justify-content:center;
    background:linear-gradient(135deg,var(--acc),var(--acc-2));
    box-shadow:0 8px 22px color-mix(in srgb,var(--acc) 34%,transparent);margin-bottom:16px}
  .brand svg{width:30px;height:30px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

  h1{font-size:24px;font-weight:700;letter-spacing:-.02em;margin:0 0 4px}
  .sub{font-size:15px;color:var(--mut);margin:0 0 20px;line-height:1.5}

  label{font-size:14px;color:var(--ink);display:block;margin:14px 0 6px;font-weight:600}
  input{width:100%;padding:13px;border:1px solid var(--bd);border-radius:12px;font-size:16px;
    background:var(--card);color:var(--ink);min-height:52px;
    transition:border-color .15s ease, box-shadow .15s ease}
  input::placeholder{color:color-mix(in srgb,var(--mut) 70%,transparent)}
  input:focus{outline:none;border-color:var(--acc);box-shadow:0 0 0 3px color-mix(in srgb,var(--acc) 22%,transparent)}

  .remember{display:flex;align-items:center;gap:10px;font-size:15px;color:var(--mut);margin-top:14px;font-weight:500}
  .remember input{width:auto;min-height:auto;accent-color:var(--acc)}

  button{width:100%;margin-top:22px;min-height:56px;border:0;border-radius:14px;cursor:pointer;
    background:linear-gradient(135deg,var(--acc),var(--acc-2));color:#fff;font-size:17px;font-weight:700;
    box-shadow:0 10px 26px color-mix(in srgb,var(--acc) 32%,transparent);
    touch-action: manipulation;transition:transform .12s ease, filter .18s ease}
  button:active{transform:scale(.98)}
  button,[role="button"]{user-select:none;-webkit-user-select:none;-webkit-touch-callout:none}

  .err{background:var(--red-bg);color:var(--red);border-radius:12px;padding:11px 13px;font-size:14px;
    font-weight:500;margin-bottom:4px}

  @media (hover:hover) and (pointer:fine){
    button:hover{filter:brightness(1.05)}
    .theme-switch:hover{border-color:color-mix(in srgb,var(--acc) 45%,var(--bd));filter:none}
  }
  @media (prefers-reduced-motion: reduce){
    *,*::before,*::after{animation-duration:.001ms !important;transition-duration:.001ms !important}
  }
  .card-top{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
  .theme-switch{width:auto;min-height:36px;margin:0;padding:4px 8px 4px 5px;border-radius:999px;
    background:var(--card-2);color:var(--ink);border:1px solid var(--bd);box-shadow:none;
    display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600;line-height:1}
  .theme-track{position:relative;width:36px;height:20px;border-radius:999px;background:var(--bd);flex-shrink:0;transition:background-color .18s ease}
  .theme-thumb{position:absolute;top:2px;left:2px;width:16px;height:16px;border-radius:50%;background:var(--card);
    display:flex;align-items:center;justify-content:center;transition:transform .18s ease, background-color .18s ease}
  .theme-thumb svg{width:11px;height:11px;stroke:currentColor;fill:none;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
  .theme-switch .ic-moon{display:none}
  .theme-switch[aria-checked="true"] .theme-track{background:var(--acc)}
  .theme-switch[aria-checked="true"] .theme-thumb{transform:translateX(16px);background:var(--acc-fg);color:var(--acc)}
  .theme-switch[aria-checked="true"] .ic-sun{display:none}
  .theme-switch[aria-checked="true"] .ic-moon{display:block}
</style>
</head>
<body>
<div class="card">
  <div class="card-top">
    <div class="brand" aria-hidden="true">
      <svg viewBox="0 0 24 24"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/></svg>
    </div>
    <button type="button" id="theme-switch" class="theme-switch" role="switch" aria-checked="false" aria-label="Ganti tema gelap atau terang">
      <span class="theme-track" aria-hidden="true">
        <span class="theme-thumb">
          <svg class="ic-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
          <svg class="ic-moon" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </span>
      </span>
      <span id="theme-label">Terang</span>
    </button>
  </div>
  <h1>Gudang</h1>
  <p class="sub">Masuk untuk mengelola data gudang.</p>

  @if($errors->any())
    <div class="err">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="/login">
    @csrf
    <label>Email</label>
    <input name="email" type="email" inputmode="email" autocomplete="email" autocapitalize="none" autocorrect="off" enterkeyhint="next" placeholder="nama@gudang.id" value="{{ old('email') }}" required autofocus>

    <label>Password</label>
    <input name="password" type="password" autocomplete="current-password" enterkeyhint="go" placeholder="••••••••" required>

    <label class="remember">
      <input name="remember" type="checkbox" value="1"> Ingat saya
    </label>

    <button type="submit">Masuk</button>
  </form>
</div>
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
})();
</script>
</body>
</html>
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
<style>
  :root{
    --bg:#f5f6fb; --card:#ffffff; --ink:#0f172a; --mut:#5b6577; --bd:#e4e8f0;
    --acc:#2563eb; --acc-2:#06b6d4; --acc-d:#1d4ed8;
    --green:#0f9d58; --green-bg:#e6f7ee; --red:#e11d48; --red-bg:#ffe8ee;
    --shadow:0 12px 40px rgba(16,24,40,.10);
  }
  @media (prefers-color-scheme: dark){
    :root{
      --bg:#0a0f1e; --card:#121a2c; --ink:#e7ecf7; --mut:#93a0b8; --bd:#243049;
      --acc:#60a5fa; --acc-2:#22d3ee; --acc-d:#3b82f6;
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
  }
  @media (prefers-reduced-motion: reduce){
    *,*::before,*::after{animation-duration:.001ms !important;transition-duration:.001ms !important}
  }
</style>
</head>
<body>
<div class="card">
  <div class="brand" aria-hidden="true">
    <svg viewBox="0 0 24 24"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/></svg>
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
</body>
</html>
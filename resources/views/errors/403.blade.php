<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" media="(prefers-color-scheme: light)" content="#f5f6fb">
<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#0a0f1e">
<meta name="color-scheme" content="light dark">
<title>Tidak ada akses</title>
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
  :root{--bg:#f5f6fb;--card:#fff;--ink:#0f172a;--mut:#5b6577;--bd:#e4e8f0;--acc:#2563eb;--acc-2:#06b6d4;--red:#e11d48;--red-bg:#ffe8ee}
  :root[data-theme="dark"]{--bg:#0a0f1e;--card:#121a2c;--ink:#e7ecf7;--mut:#93a0b8;--bd:#243049;--acc:#60a5fa;--acc-2:#22d3ee;--red:#fb7185;--red-bg:#3a1220}
  @media (prefers-color-scheme: dark){:root:not([data-theme="light"]){--bg:#0a0f1e;--card:#121a2c;--ink:#e7ecf7;--mut:#93a0b8;--bd:#243049;--acc:#60a5fa;--acc-2:#22d3ee;--red:#fb7185;--red-bg:#3a1220}}
  *{box-sizing:border-box}
  body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:var(--bg);color:var(--ink);
    display:flex;align-items:center;justify-content:center;min-height:100vh;min-height:100svh;padding:20px;
    padding-top:calc(20px + env(safe-area-inset-top,0px));padding-bottom:calc(20px + env(safe-area-inset-bottom,0px))}
  .card{width:100%;max-width:400px;background:var(--card);border:1px solid var(--bd);border-radius:22px;padding:28px;box-shadow:0 12px 40px rgba(16,24,40,.10)}
  .ic{width:54px;height:54px;border-radius:15px;background:var(--red-bg);color:var(--red);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:22px;margin-bottom:14px}
  h1{font-size:20px;margin:0 0 6px}
  p{font-size:15px;color:var(--mut);margin:0 0 18px;line-height:1.5}
  button.btn{display:block;width:100%;border:0;cursor:pointer;text-align:center;text-decoration:none;border-radius:14px;padding:15px;font-size:16px;font-weight:700;
    background:linear-gradient(135deg,var(--acc),var(--acc-2));color:#fff;touch-action:manipulation}
  a.sec{display:block;text-align:center;text-decoration:none;border-radius:14px;padding:13px;font-size:15px;font-weight:600;
    color:var(--ink);border:1px solid var(--bd);margin-top:10px}
</style>
</head>
<body>
  <div class="card">
    <div class="ic">403</div>
    <h1>Tidak ada akses</h1>
    <p>Akun yang sedang masuk tidak punya izin untuk halaman ini. Keluar lalu masuk sebagai admin.</p>
    <form method="POST" action="/logout" style="margin:0">
      @csrf
      <button type="submit" class="btn">Keluar</button>
    </form>
    <a class="sec" href="/login">Ke halaman masuk</a>
  </div>
</body>
</html>

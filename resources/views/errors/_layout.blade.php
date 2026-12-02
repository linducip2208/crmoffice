@php
    $appName = config('app.name', 'crmoffice');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $code ?? 'Error' }} — {{ $appName }}</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;color:#f5f5f4;background:#09090b;line-height:1.6;-webkit-font-smoothing:antialiased;min-height:100vh;display:flex;flex-direction:column}
        a{border-radius:6px}
        a:focus-visible{outline:2px solid #10b981;outline-offset:2px}
        header{padding:20px clamp(20px,4vw,32px)}
        header a{display:inline-flex;align-items:center;gap:10px;color:#fafaf9;text-decoration:none;font-weight:800;font-size:18px;letter-spacing:-.01em}
        .logo-mark{width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,#10b981,#0d9488);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:15px}
        main{position:relative;flex:1;display:flex;align-items:center;justify-content:center;padding:20px;overflow:hidden;text-align:center}
        .bg-dot{position:absolute;inset:0;background-image:radial-gradient(rgba(16,185,129,.14) 1px,transparent 1px);background-size:20px 20px;opacity:.3;pointer-events:none}
        .glow{position:absolute;width:420px;height:420px;border-radius:50%;filter:blur(90px);opacity:.25;pointer-events:none}
        .glow-a{top:-160px;left:-160px;background:#059669}
        .glow-b{bottom:-160px;right:-160px;background:#0d9488}
        .inner{position:relative;max-width:640px;padding:48px 0}
        .pill{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#a7f3d0;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:99px;padding:6px 14px;margin-bottom:32px}
        .code{font-size:clamp(72px,14vw,144px);font-weight:800;line-height:1;letter-spacing:-.03em;background:linear-gradient(90deg,#6ee7b7,#5eead4,#f9a8d4);-webkit-background-clip:text;background-clip:text;color:transparent}
        h2{margin-top:24px;font-size:clamp(24px,4vw,36px);font-weight:800;letter-spacing:-.02em}
        .msg{margin-top:16px;color:#d6d3d1;font-size:clamp(15px,2vw,18px);line-height:1.7;max-width:480px;margin-left:auto;margin-right:auto}
        .actions{margin-top:40px;display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:12px}
        .btn-primary{display:inline-flex;align-items:center;gap:8px;font-size:16px;font-weight:600;background:#fff;color:#09090b;padding:14px 24px;border-radius:12px;text-decoration:none}
        .btn-primary:hover{background:#f5f5f4}
        .btn-ghost{display:inline-flex;align-items:center;gap:8px;font-size:16px;font-weight:600;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.2);color:#fff;padding:14px 24px;border-radius:12px;text-decoration:none}
        .btn-ghost:hover{background:rgba(255,255,255,.14)}
        .detail{margin-top:40px;display:inline-block;text-align:left;background:rgba(0,0,0,.3);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:12px 20px;font-family:ui-monospace,monospace;font-size:12px;color:#a8a29e}
        footer{padding:20px;text-align:center;font-size:12px;color:#78716c}
        footer a{color:#a8a29e}
        footer a:hover{color:#fff}
    </style>
</head>
<body>
  <header>
    <a href="/">
      <span class="logo-mark">c</span>
      <span>{{ $appName }}</span>
    </a>
  </header>

  <main>
    <div class="bg-dot"></div>
    <div class="glow glow-a"></div>
    <div class="glow glow-b"></div>

    <div class="inner">
      <div class="pill">
        Error · {{ $code ?? '???' }}
      </div>
      <div class="code">{{ $code ?? '???' }}</div>
      <h2>{{ $heading ?? 'Sesuatu salah.' }}</h2>
      <p class="msg">{{ $message ?? 'Halaman ini tidak tersedia. Coba kembali ke beranda.' }}</p>

      <div class="actions">
        <a href="/" class="btn-primary">
          ← Kembali ke Beranda
        </a>
        <a href="/contact" class="btn-ghost">
          Lapor Masalah
        </a>
      </div>

      @isset($detail)
        <div class="detail">
          {{ $detail }}
        </div>
      @endisset
    </div>
  </main>

  <footer>
    © {{ date('Y') }} {{ $appName }} · <a href="/sitemap.xml">Sitemap</a> · <a href="/api/v1/health">Status</a>
  </footer>
</body>
</html>

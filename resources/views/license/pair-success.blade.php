<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="refresh" content="4; url=/">
<title>Aktivasi Berhasil</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;min-height:100vh;background:linear-gradient(135deg,#ecfdf5,#fff 55%,#f0fdfa);display:flex;align-items:center;justify-content:center;padding:40px 16px;color:#0f172a}
  a{border-radius:6px}
  a:focus-visible{outline:2px solid #059669;outline-offset:2px}
  @keyframes check-pop{0%{transform:scale(0);opacity:0}50%{transform:scale(1.2)}100%{transform:scale(1);opacity:1}}
  @keyframes fade-up{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
  @media (prefers-reduced-motion:reduce){.check-pop,.fade-up{animation:none}}
  .check-pop{animation:check-pop .6s cubic-bezier(.34,1.56,.64,1)}
  .fade-up{animation:fade-up .5s ease-out .3s both}
  .wrap{width:100%;max-width:560px}
  .card{background:#fff;border-radius:16px;box-shadow:0 24px 64px -16px rgba(6,78,59,.25);overflow:hidden;border:1px solid #e7e5e4}
  .banner{background:linear-gradient(135deg,#10b981,#0d9488);padding:40px 28px;text-align:center;color:#fff}
  .check-ring{display:inline-flex;align-items:center;justify-content:center;width:80px;height:80px;background:rgba(255,255,255,.2);border-radius:50%;margin-bottom:16px}
  .banner h1{font-size:24px;font-weight:800;letter-spacing:-.01em}
  .banner p{color:#d1fae5;margin-top:4px;font-size:14px}
  .body{padding:28px;display:grid;gap:16px}
  .panel{background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:20px}
  .panel .lbl{font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px}
  .product-name{font-size:18px;font-weight:800;color:#0f172a}
  .product-ver{font-size:13px;color:#64748b}
  .grid2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  @media(max-width:480px){.grid2{grid-template-columns:1fr}}
  .mono{font-family:ui-monospace,monospace;font-size:13px;color:#0f172a;word-break:break-all}
  .confirm{background:#ecfdf5;border:1px solid #a7f3d0;border-radius:10px;padding:16px;display:flex;gap:12px;font-size:14px;color:#065f46;line-height:1.6}
  .cta{display:block;width:100%;text-align:center;padding:14px 24px;background:#09090b;color:#fff;font-weight:700;text-decoration:none;border-radius:10px}
  .cta:hover{background:#1c1917}
  .redirect{text-align:center;font-size:12px;color:#64748b}
</style>
</head>
<body>

<div class="wrap">
  <div class="card">

    <div class="banner">
      <div class="check-ring check-pop">
        <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="3">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
      </div>
      <h1>Aktivasi Berhasil</h1>
      <p>Aplikasi siap digunakan.</p>
    </div>

    <div class="body fade-up">

      <div class="panel">
        <div class="lbl">Produk</div>
        <div class="product-name">{{ $data['product']['name'] ?? 'Aplikasi' }}</div>
        <div class="product-ver">Versi v{{ $data['product']['version'] ?? '1.0.0' }}</div>
      </div>

      <div class="grid2">
        <div class="panel">
          <div class="lbl">Domain Terkunci</div>
          <div class="mono">{{ $data['domain'] ?? '-' }}</div>
        </div>

        @if(!empty($data['license']['support_until']))
        <div class="panel">
          <div class="lbl">Support Aktif Sampai</div>
          <div style="font-weight:600;font-size:14px">{{ \Illuminate\Support\Carbon::parse($data['license']['support_until'])->format('d M Y') }}</div>
        </div>
        @endif
      </div>

      <div class="confirm">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#059669" style="flex-shrink:0;margin-top:2px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        <div>
          <strong>Konfirmasi:</strong> nama produk di atas harus cocok dengan yang kamu beli. Kalau salah, klik "Revoke" di marketplace dan re-pair dengan key yang benar.
        </div>
      </div>

      <a href="/" class="cta">
        Masuk ke Aplikasi →
      </a>

      <p class="redirect">
        Auto-redirect dalam 4 detik...
      </p>
    </div>
  </div>
</div>

</body>
</html>

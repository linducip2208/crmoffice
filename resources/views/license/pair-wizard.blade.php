<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aktivasi Aplikasi</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;min-height:100vh;background:linear-gradient(135deg,#022c22,#064e3b 55%,#022c22);display:flex;align-items:center;justify-content:center;padding:40px 16px;color:#0f172a}
  a{border-radius:4px}
  a:focus-visible,button:focus-visible,input:focus-visible{outline:2px solid #10b981;outline-offset:2px}
  .wrap{width:100%;max-width:560px}
  .hero{text-align:center;margin-bottom:24px}
  .icon-ring{display:inline-flex;align-items:center;justify-content:center;width:64px;height:64px;background:rgba(16,185,129,.12);border:1px solid rgba(16,185,129,.35);border-radius:16px;margin-bottom:16px;animation:pulse-ring 2.5s cubic-bezier(.66,0,0,1) infinite}
  @keyframes pulse-ring{0%{box-shadow:0 0 0 0 rgba(16,185,129,.4)}70%{box-shadow:0 0 0 12px rgba(16,185,129,0)}100%{box-shadow:0 0 0 0 rgba(16,185,129,0)}}
  @media (prefers-reduced-motion:reduce){.icon-ring{animation:none}}
  .hero h1{font-size:30px;font-weight:800;color:#fff;letter-spacing:-.02em}
  .hero p{color:#a7f3d0;margin-top:8px;font-size:14px}
  .card{background:#fff;border-radius:16px;box-shadow:0 24px 64px -16px rgba(0,0,0,.5);overflow:hidden}
  form{padding:28px;display:grid;gap:20px}
  .err{background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:14px 16px;display:flex;gap:12px;font-size:14px;color:#b91c1c;line-height:1.6}
  .lbl{display:block;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px}
  .domain{display:flex;align-items:center;gap:10px;padding:14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px}
  .domain code{font-family:ui-monospace,monospace;font-size:14px;color:#0f172a}
  .domain .auto{margin-left:auto;font-size:11px;color:#94a3b8}
  .hint{font-size:12px;color:#64748b;margin-top:6px}
  input[type=text]{display:block;width:100%;padding:14px 16px;background:#fff;border:1px solid #cbd5e1;border-radius:10px;font-family:ui-monospace,monospace;font-size:15px;text-transform:uppercase;letter-spacing:.08em;text-align:center;color:#0f172a}
  input[type=text]:focus{border-color:#10b981;box-shadow:0 0 0 3px rgba(16,185,129,.15);outline:none}
  input[type=text]::placeholder{color:#cbd5e1}
  button[type=submit]{width:100%;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:14px 24px;background:linear-gradient(135deg,#10b981,#0d9488);color:#fff;font-weight:700;font-size:15px;border:none;border-radius:10px;cursor:pointer;box-shadow:0 8px 24px -8px rgba(16,185,129,.5)}
  button[type=submit]:hover:not(:disabled){filter:brightness(1.05)}
  button[type=submit]:disabled{opacity:.5;cursor:not-allowed}
  .foot{border-top:1px solid #f1f5f9;background:#f8fafc;padding:20px 28px}
  .foot p{font-size:12px;color:#64748b;text-align:center;line-height:1.7}
  .foot a{color:#059669;font-weight:600}
  .note{text-align:center;font-size:12px;color:#6ee7b7;margin-top:24px}
  .note code{color:#a7f3d0}
</style>
</head>
<body>

<div class="wrap">
  <div class="hero">
    <div class="icon-ring">
      <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="#6ee7b7" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
    </div>
    <h1>Aktivasi Aplikasi</h1>
    <p>Aplikasi ini perlu di-aktivasi sebelum bisa digunakan.</p>
  </div>

  <div class="card">
    <form method="POST" action="/__pair">
      @csrf

      @if($error)
        <div class="err" role="alert">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="flex-shrink:0;margin-top:2px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
          <div>{{ $error }}</div>
        </div>
      @endif

      <div>
        <label class="lbl">Domain Terdeteksi</label>
        <div class="domain">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#94a3b8"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <code>{{ $domain }}</code>
          <span class="auto">auto</span>
        </div>
        <p class="hint">Domain di-deteksi otomatis dari browser kamu — tidak bisa diubah manual.</p>
      </div>

      <div>
        <label for="activation_key" class="lbl">Activation Key</label>
        <input
          type="text"
          name="activation_key"
          id="activation_key"
          value="{{ $old_key }}"
          placeholder="XXXXX-XXXXX-XXXXX-XXXXX"
          autocomplete="off"
          autofocus
          oninput="this.value = this.value.toUpperCase()"
        >
        <p class="hint">Format: 4 grup × 5 karakter, dipisahkan tanda hubung.</p>
      </div>

      <button
        type="submit"
        id="submitBtn"
      >
        <span id="submitText">Aktivasi</span>
        <svg id="submitIcon" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
      </button>
    </form>

    <div class="foot">
      <p>
        Belum punya activation key?
        <a href="{{ $marketplace_url }}/user/licenses" target="_blank" rel="noopener">
          Buka marketplace ↗
        </a>
        — login → /user/licenses → copy key dari kartu lisensimu.
      </p>
    </div>
  </div>

  <p class="note">
    Setelah aktivasi, file <code>.license.lock</code> akan dibuat otomatis. Domain ter-bind permanen sampai di-revoke dari marketplace.
  </p>
</div>

<script>
  document.querySelector('form').addEventListener('submit', function() {
    var btn  = document.getElementById('submitBtn');
    var text = document.getElementById('submitText');
    btn.disabled = true;
    text.textContent = 'Memvalidasi key...';
  });
</script>

</body>
</html>

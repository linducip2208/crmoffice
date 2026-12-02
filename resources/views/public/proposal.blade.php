@extends('public._layout', ['title' => 'Proposal ' . $proposal->number])

@section('content')
<div class="doc">
  <div class="doc-header">
    <div>
      <div class="doc-title">PROPOSAL</div>
      <div class="doc-num">{{ $proposal->number }} · {{ $proposal->subject }}</div>
    </div>
    <div class="meta">
      @if($proposal->open_until)<div><strong>Open until:</strong> {{ $proposal->open_until->format('d M Y') }}</div>@endif
      <div style="margin-top:8px"><span class="badge badge-{{ $proposal->status }}">{{ ucfirst($proposal->status) }}</span></div>
    </div>
  </div>

  <div class="grid">
    <div class="section">
      <h3>Prepared For</h3>
      <div class="address"><strong>{{ $proposal->client?->company_name ?? $proposal->lead?->name }}</strong></div>
    </div>
    <div class="section" style="text-align:right">
      <h3>Value</h3>
      <div style="font-size:24px;font-weight:800;color:#059669">{{ $proposal->currency->symbol ?? 'Rp' }} {{ number_format($proposal->total, 0, ',', '.') }}</div>
    </div>
  </div>

  <div class="body-content" style="margin:24px 0">
    {!! $proposal->content !!}
  </div>

  @if(in_array($proposal->status, ['draft', 'sent']))
    <form id="acceptForm" method="POST" action="/public/proposals/{{ $proposal->public_token }}/accept" style="margin-top:24px;padding:24px;background:#f8fafc;border-radius:8px">
      @csrf
      <h3 style="font-size:16px;font-weight:700;margin-bottom:14px">Accept this proposal</h3>
      <div class="field">
        <label class="label">Your Full Name (typed signature)</label>
        <input class="input" type="text" name="typed_name" required maxlength="180">
      </div>
      <div class="field">
        <label class="label">Draw signature (optional — kept together with typed name)</label>
        <canvas id="sigPad" width="520" height="160" style="width:100%;max-width:520px;height:160px;border:1px solid #cbd5e1;border-radius:7px;background:#fff;touch-action:none;cursor:crosshair"></canvas>
        <div style="margin-top:8px;display:flex;gap:8px">
          <button type="button" id="sigClear" class="btn btn-outline" style="padding:8px 16px">Clear</button>
        </div>
        <input type="hidden" name="signature_base64" id="sigInput">
      </div>
      <button type="submit" class="btn btn-success">✓ I accept this proposal</button>
    </form>
    <script>
    (function () {
      var canvas = document.getElementById('sigPad');
      if (!canvas) return;
      var ctx = canvas.getContext('2d');
      ctx.lineWidth = 2; ctx.lineCap = 'round'; ctx.strokeStyle = '#0f172a';
      var drawing = false, hasDrawn = false, last = null;
      function pos(e) {
        var r = canvas.getBoundingClientRect();
        var x = (e.touches && e.touches[0] ? e.touches[0].clientX : e.clientX) - r.left;
        var y = (e.touches && e.touches[0] ? e.touches[0].clientY : e.clientY) - r.top;
        return { x: x * (canvas.width / r.width), y: y * (canvas.height / r.height) };
      }
      function start(e) { e.preventDefault(); drawing = true; last = pos(e); }
      function move(e) {
        if (!drawing) return; e.preventDefault();
        var p = pos(e);
        ctx.beginPath(); ctx.moveTo(last.x, last.y); ctx.lineTo(p.x, p.y); ctx.stroke();
        last = p; hasDrawn = true;
      }
      function stop() { drawing = false; }
      canvas.addEventListener('mousedown', start);
      canvas.addEventListener('mousemove', move);
      window.addEventListener('mouseup', stop);
      canvas.addEventListener('touchstart', start, { passive: false });
      canvas.addEventListener('touchmove', move, { passive: false });
      canvas.addEventListener('touchend', stop);
      document.getElementById('sigClear').addEventListener('click', function () {
        ctx.clearRect(0, 0, canvas.width, canvas.height); hasDrawn = false;
        document.getElementById('sigInput').value = '';
      });
      document.getElementById('acceptForm').addEventListener('submit', function () {
        document.getElementById('sigInput').value = hasDrawn ? canvas.toDataURL('image/png') : '';
      });
    })();
    </script>
  @elseif($proposal->status === 'accepted')
    <div class="alert alert-success">Diterima oleh <strong>{{ $proposal->accepted_by_name }}</strong> pada {{ $proposal->accepted_at?->format('d M Y H:i') }}</div>
    @if($proposal->accepted_signature)
      <div class="section">
        <h3>Signature</h3>
        @if(str_starts_with($proposal->accepted_signature, 'data:image'))
          <img src="{{ $proposal->accepted_signature }}" alt="Signature" style="max-width:320px;border:1px solid #e5e7eb;border-radius:8px;background:#fff">
        @else
          <div style="font-family:cursive;font-size:22px">{{ $proposal->accepted_signature }}</div>
        @endif
      </div>
    @endif
  @endif
</div>
@endsection

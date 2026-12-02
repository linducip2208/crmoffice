<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM Office — Grow Your Business Smarter &amp; Faster</title>
    <meta name="description" content="Kelola pelanggan, penjualan, proyek, keuangan, dan support dalam satu platform modern yang powerful dan mudah digunakan.">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans bg-white text-slate-900 antialiased">
{{-- ============ HEADER ============ --}}
<header class="sticky top-0 z-50 bg-white border-b border-slate-100">
  <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
    <a href="/" class="flex items-center gap-2">
      <span class="w-9 h-9 rounded-xl bg-blue-600 grid place-items-center text-white font-black text-lg">C</span>
      <span class="leading-tight"><span class="block font-extrabold text-slate-900 text-[15px]">CRM Office</span><span class="block text-[10px] text-slate-400">Business Management Platform</span></span>
    </a>
    <nav class="hidden md:flex items-center gap-7 text-[14px] font-medium text-slate-700">
      <a href="#" class="text-blue-600 font-semibold border-b-2 border-blue-600 pb-0.5">Home</a>
      <a href="#fitur" class="hover:text-blue-600">Features ▾</a>
      <a href="#alur" class="hover:text-blue-600">Solutions ▾</a>
      <a href="#harga" class="hover:text-blue-600">Pricing</a>
      <a href="#portal" class="hover:text-blue-600">Resources ▾</a>
    </nav>
    <div class="flex items-center gap-2">
      <a href="/admin" class="hidden sm:inline-flex items-center gap-1.5 text-[13px] font-bold px-4 py-2 rounded-full bg-slate-900 text-white">▶ Live Demo</a>
      <a href="/admin" class="text-[13px] font-bold px-4 py-2 rounded-full bg-blue-600 text-white hover:bg-blue-700">Get Started →</a>
    </div>
  </div>
</header>

{{-- ============ HERO ============ --}}
<section class="relative overflow-hidden bg-gradient-to-b from-blue-50/80 via-white to-white">
  <div class="absolute -top-24 right-[-10%] w-[60%] h-[420px] bg-gradient-to-br from-blue-700 via-blue-600 to-blue-400 rounded-bl-[4rem] -z-0"></div>
  <div class="relative max-w-6xl mx-auto px-4 pt-10 pb-8 grid lg:grid-cols-[1fr_1.15fr] gap-8 items-center">
    <div>
      <span class="inline-flex items-center gap-1 text-[12px] font-semibold bg-orange-50 text-slate-700 border border-orange-100 px-3 py-1.5 rounded-full">🚀 All-in-One Business Solution</span>
      <h1 class="mt-4 text-[40px] leading-[1.08] font-extrabold text-slate-900">CRM Office<br>Grow Your Business<br><span class="text-blue-600">Smarter &amp; Faster</span></h1>
      <p class="mt-4 text-[14px] text-slate-600 leading-relaxed">Kelola pelanggan, penjualan, proyek, keuangan, dan support dalam satu platform modern yang powerful dan mudah digunakan.</p>
      <ul class="mt-5 grid grid-cols-2 gap-x-4 gap-y-2.5 text-[13px] font-medium text-slate-700">
        <li class="flex gap-2"><span class="w-5 h-5 rounded-full bg-blue-600 text-white text-[11px] grid place-items-center shrink-0">✓</span>CRM &amp; Sales Management</li>
        <li class="flex gap-2"><span class="w-5 h-5 rounded-full bg-blue-600 text-white text-[11px] grid place-items-center shrink-0">✓</span>Helpdesk &amp; Support</li>
        <li class="flex gap-2"><span class="w-5 h-5 rounded-full bg-blue-600 text-white text-[11px] grid place-items-center shrink-0">✓</span>Project Management</li>
        <li class="flex gap-2"><span class="w-5 h-5 rounded-full bg-blue-600 text-white text-[11px] grid place-items-center shrink-0">✓</span>Marketing Automation</li>
        <li class="flex gap-2"><span class="w-5 h-5 rounded-full bg-blue-600 text-white text-[11px] grid place-items-center shrink-0">✓</span>Finance &amp; Invoicing</li>
        <li class="flex gap-2"><span class="w-5 h-5 rounded-full bg-blue-600 text-white text-[11px] grid place-items-center shrink-0">✓</span>AI Assistant</li>
      </ul>
      <div class="mt-6 flex flex-wrap gap-3">
        <a href="/admin" class="px-5 py-2.5 rounded-full bg-blue-600 text-white text-[13px] font-bold hover:bg-blue-700">🚀 Mulai Sekarang →</a>
        <a href="/admin" class="px-5 py-2.5 rounded-full border border-slate-300 text-[13px] font-bold text-slate-700 hover:border-blue-600 hover:text-blue-600">▷ Lihat Demo</a>
      </div>
      <div class="mt-5 flex items-center gap-3">
        <div class="flex -space-x-2">
          <span class="w-8 h-8 rounded-full bg-amber-200 border-2 border-white grid place-items-center text-[10px]">👩</span>
          <span class="w-8 h-8 rounded-full bg-sky-200 border-2 border-white grid place-items-center text-[10px]">👨</span>
          <span class="w-8 h-8 rounded-full bg-emerald-200 border-2 border-white grid place-items-center text-[10px]">👩</span>
        </div>
        <p class="text-[11px] text-slate-500 leading-snug">Dipercaya oleh <b class="text-slate-800">10.000+</b> bisnis<br>di seluruh Indonesia</p>
      </div>
    </div>
    <div class="relative">
      <img src="{{ asset('marketing/landing/mock-hero.png') }}" alt="Dashboard CRM Office" class="relative rounded-2xl w-full shadow-2xl border border-white/60">
    </div>
  </div>
  {{-- trust bar --}}
  <div class="relative max-w-6xl mx-auto px-4 pb-8">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 bg-blue-50/90 border border-blue-100/60 rounded-2xl px-6 py-4">
      <div class="flex items-center gap-3"><span class="text-2xl">🏢</span><span><b class="block text-slate-900 text-[15px]">10K+</b><span class="text-[11px] text-slate-500">Happy Customers</span></span></div>
      <div class="flex items-center gap-3"><span class="text-2xl">🚀</span><span><b class="block text-slate-900 text-[15px]">99.9%</b><span class="text-[11px] text-slate-500">Uptime Guarantee</span></span></div>
      <div class="flex items-center gap-3"><span class="text-2xl">⚡</span><span><b class="block text-slate-900 text-[15px]">&lt; 200ms</b><span class="text-[11px] text-slate-500">Fast Performance</span></span></div>
      <div class="flex items-center gap-3"><span class="text-2xl">🛡️</span><span><b class="block text-slate-900 text-[15px]">Enterprise-Grade</b><span class="text-[11px] text-slate-500">Security</span></span></div>
    </div>
  </div>
</section>

{{-- ============ FEATURES ============ --}}
<section id="fitur" class="max-w-6xl mx-auto px-4 py-12">
  <p class="text-center text-[12px] font-bold text-blue-600">— Complete Business Management —</p>
  <h2 class="text-center text-[26px] font-extrabold text-slate-900 mt-2">Satu Platform, Semua Kebutuhan Bisnis Anda</h2>
  <p class="text-center text-slate-500 text-[13px] mt-2">Dari mendapatkan lead hingga laporan keuangan, semua terintegrasi dengan sempurna.</p>
  <div class="mt-8 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3">
    @php $cards = [
      ['CRM & Contacts','Kelola pelanggan dan prospek dengan mudah.','bg-sky-500','👥'],
      ['Sales Management','Estimasi, proposal, dan kontrak profesional.','bg-green-500','📊'],
      ['Project Management','Kelola proyek, tugas, dan timeline.','bg-violet-500','✅'],
      ['Helpdesk & Support','Ticket, SLA dan knowledge base.','bg-orange-400','🎧'],
      ['Finance & Invoicing','Invoice, pembayaran, dan pengeluaran.','bg-green-600','💰'],
      ['Marketing Tools','Landing page, blog, dan newsletter.','bg-pink-500','📣'],
      ['AI Assistant','Draft proposal, ringkas tiket, dan banyak lagi.','bg-purple-500','🤖'],
      ['Keamanan Terdepan','RBAC, 2FA, dan audit log.','bg-green-500','🛡️'],
      ['Integrasi Fleksibel','Payment, email, SMS, dan webhook.','bg-blue-500','🧩'],
      ['Laporan Lengkap','Analitik bisnis real-time.','bg-cyan-500','📈'],
    ]; @endphp
    @foreach($cards as $c)
    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm hover:shadow-md transition">
      <span class="inline-grid place-items-center w-9 h-9 rounded-xl {{ $c[2] }} text-lg">{{ $c[3] }}</span>
      <h3 class="mt-2.5 font-bold text-slate-900 text-[13px]">{{ $c[0] }}</h3>
      <p class="text-[11px] text-slate-500 mt-1 leading-snug">{{ $c[1] }}</p>
    </div>
    @endforeach
  </div>
</section>

{{-- ============ WORKFLOW ============ --}}
<section id="alur" class="bg-blue-50/70 py-12">
  <div class="max-w-6xl mx-auto px-4">
    <p class="text-[12px] font-bold text-blue-600">— Alur Kerja yang Terintegrasi</p>
    <h2 class="text-[26px] font-extrabold text-slate-900 leading-tight">Dari Lead hingga<br>Loyal Customer</h2>
    <p class="text-[13px] text-slate-500 mt-2 max-w-md">Automasi proses bisnis Anda dengan alur kerja yang terstruktur dan efisien.</p>
    <div class="mt-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3">
      @php $flows=[['👥','Lead & Customer','Dapatkan prospek dari berbagai sumber'],['📄','Proposal & Contract','Buat penawaran profesional'],['🚀','Project & Task','Kelola proyek dengan mudah'],['🧾','Invoice & Payment','Terima pembayaran lebih cepat'],['💜','Customer Satisfaction','Bangun hubungan jangka panjang']]; @endphp
      @foreach($flows as $i => $f)
      <div class="relative bg-white rounded-2xl p-5 text-center shadow-sm">
        @if($i < 4)<span class="hidden lg:block absolute top-1/2 -right-3 text-blue-500 font-bold">→</span>@endif
        <div class="text-2xl">{{ $f[0] }}</div>
        <h3 class="font-bold text-[13px] text-slate-900 mt-2">{{ $f[1] }}</h3>
        <p class="text-[11px] text-slate-500 mt-1">{{ $f[2] }}</p>
      </div>
      @endforeach
    </div>
    <a href="#harga" class="inline-block mt-6 px-5 py-2.5 rounded-full bg-blue-600 text-white text-[13px] font-bold hover:bg-blue-700">Pelajari Lebih Lanjut →</a>
  </div>
</section>

{{-- ============ PORTAL + TESTIMONIAL ============ --}}
<section id="portal" class="max-w-6xl mx-auto px-4 py-12 grid lg:grid-cols-[1.1fr_1fr] gap-8 items-start">
  <div>
    <img src="{{ asset('marketing/landing/mock-portal.png') }}" alt="Customer Portal & Mobile" class="rounded-2xl w-full border border-slate-100 shadow-lg">
    <p class="text-[12px] font-bold text-blue-600 mt-8">Untuk Pelanggan &amp; Tim Anda</p>
    <h2 class="text-[26px] font-extrabold text-slate-900 leading-tight">Customer Portal<br>&amp; Mobile Access</h2>
    <p class="text-[13px] text-slate-500 mt-2">Berikan pengalaman terbaik bagi pelanggan dengan portal modern dan aplikasi mobile.</p>
    <ul class="mt-4 space-y-2 text-[13px] font-medium text-slate-700">
      <li class="flex gap-2"><span class="w-5 h-5 rounded-full bg-blue-600 text-white text-[11px] grid place-items-center shrink-0">✓</span>Lihat invoice &amp; riwayat pembayaran</li>
      <li class="flex gap-2"><span class="w-5 h-5 rounded-full bg-blue-600 text-white text-[11px] grid place-items-center shrink-0">✓</span>Pantau proyek dan tiket</li>
      <li class="flex gap-2"><span class="w-5 h-5 rounded-full bg-blue-600 text-white text-[11px] grid place-items-center shrink-0">✓</span>Akses kapan saja, di mana saja</li>
    </ul>
  </div>
  <div class="bg-slate-50 border border-slate-100 rounded-2xl p-7 relative">
    <div class="text-[48px] leading-none text-blue-600 font-black">“</div>
    <p class="text-[14px] text-slate-700 leading-relaxed -mt-4">"CRM Office benar-benar solusi lengkap untuk bisnis kami. Fitur-fiturnya sangat membantu dan dukungannya luar biasa!"</p>
    <div class="flex items-center gap-3 mt-5">
      <img src="{{ asset('marketing/landing/mock-avatar.png') }}" class="w-12 h-12 rounded-full object-cover border border-slate-200" alt="Budi Santoso">
      <div><div class="font-bold text-[13px] text-slate-900">Budi Santoso</div><div class="text-[11px] text-slate-500">CEO, PT Maju Bersama</div><div class="text-amber-400 text-[12px]">★★★★★</div></div>
    </div>
    <div class="flex items-center justify-between mt-5">
      <span class="w-8 h-8 rounded-full bg-white shadow grid place-items-center text-slate-600">←</span>
      <span class="flex gap-1.5"><span class="w-2 h-2 rounded-full bg-blue-600"></span><span class="w-2 h-2 rounded-full bg-slate-300"></span><span class="w-2 h-2 rounded-full bg-slate-300"></span><span class="w-2 h-2 rounded-full bg-slate-300"></span></span>
      <span class="w-8 h-8 rounded-full bg-white shadow grid place-items-center text-slate-600">→</span>
    </div>
  </div>
</section>

{{-- ============ PRICING ============ --}}
<section id="harga" class="max-w-6xl mx-auto px-4 pb-12">
  <p class="text-center text-[12px] font-bold text-blue-600">— Paket Harga —</p>
  <h2 class="text-center text-[24px] font-extrabold text-slate-900">Investasi Terbaik untuk Pertumbuhan Bisnis Anda</h2>
  <div class="mt-8 grid md:grid-cols-3 gap-4 items-stretch">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 flex flex-col">
      <div class="flex items-start justify-between"><div><h3 class="font-bold text-slate-900">Starter</h3><p class="text-[11px] text-slate-500">Untuk bisnis kecil &amp; freelancer</p></div><span class="text-2xl text-blue-200">✈</span></div>
      <p class="mt-3 text-[22px] font-extrabold text-slate-900">Rp 499.000 <span class="text-[12px] font-normal text-slate-500">/bulan</span></p>
      <ul class="mt-3 space-y-1.5 text-[12px] text-slate-600"><li>✓ Semua fitur dasar</li><li>✓ Prioritas support email</li><li>✓ Update gratis</li></ul>
      <a href="/admin" class="mt-auto pt-5 block text-center border border-blue-600 rounded-xl py-2.5 text-[13px] font-bold text-blue-600">Pilih Paket</a>
    </div>
    <div class="rounded-2xl border-2 border-blue-600 bg-white p-6 flex flex-col relative shadow-lg">
      <span class="absolute -top-3 left-1/2 -translate-x-1/2 text-[11px] font-bold bg-blue-600 text-white px-3 py-1 rounded-full whitespace-nowrap">Paling Populer</span>
      <div class="flex items-start justify-between"><div><h3 class="font-bold text-slate-900">Professional</h3><p class="text-[11px] text-slate-500">Untuk tim yang berkembang</p></div><span class="text-2xl text-blue-600">🚀</span></div>
      <p class="mt-3 text-[22px] font-extrabold text-slate-900">Rp 999.000 <span class="text-[12px] font-normal text-slate-500">/bulan</span></p>
      <ul class="mt-3 space-y-1.5 text-[12px] text-slate-600"><li>✓ Semua fitur premium</li><li>✓ Prioritas support</li><li>✓ Integrasi lengkap</li></ul>
      <a href="/admin" class="mt-auto pt-5 block text-center bg-blue-600 text-white rounded-xl py-2.5 text-[13px] font-bold">Mulai Sekarang</a>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-6 flex flex-col">
      <div class="flex items-start justify-between"><div><h3 class="font-bold text-slate-900">Enterprise</h3><p class="text-[11px] text-slate-500">Untuk perusahaan besar</p></div><span class="text-2xl text-blue-200">🏢</span></div>
      <p class="mt-3 text-[22px] font-extrabold text-slate-900">Rp 2.499.000 <span class="text-[12px] font-normal text-slate-500">/bulan</span></p>
      <ul class="mt-3 space-y-1.5 text-[12px] text-slate-600"><li>✓ Fitur enterprise</li><li>✓ Dedicated support</li><li>✓ Custom integration</li></ul>
      <a href="/contact" class="mt-auto pt-5 block text-center border border-blue-600 rounded-xl py-2.5 text-[13px] font-bold text-blue-600">Hubungi Kami</a>
    </div>
  </div>
</section>

{{-- ============ CTA ============ --}}
<section class="bg-gradient-to-r from-blue-900 via-blue-700 to-blue-500 text-white">
  <div class="max-w-6xl mx-auto px-4 py-10 flex flex-col md:flex-row items-center justify-between gap-4">
    <div class="flex items-start gap-3">
      <span class="text-3xl">✈</span>
      <div><h2 class="font-extrabold text-[18px]">Siap meningkatkan produktivitas bisnis Anda?</h2><p class="text-[13px] text-blue-100">Mulai sekarang juga dan rasakan perbedaannya!</p></div>
    </div>
    <div class="flex flex-wrap gap-3">
      <a href="#" class="bg-green-500 hover:bg-green-600 px-5 py-3 rounded-full text-[13px] font-bold">✆ Chat WhatsApp 0812 9605 2010 →</a>
      <a href="/admin" class="border border-white/60 px-5 py-3 rounded-full text-[13px] font-bold">Lihat Demo</a>
    </div>
  </div>
</section>
</body>
</html>

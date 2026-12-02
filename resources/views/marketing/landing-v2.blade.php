@extends('marketing._layout', [
    'title' => 'CRM Office — Grow Your Business Smarter & Faster',
    'description' => 'Kelola pelanggan, penjualan, proyek, keuangan, dan support dalam satu platform modern. CRM & Sales, Project, Finance & Invoicing, Helpdesk, Marketing Automation, AI Assistant.',
    'canonical' => url('/'),
])

@section('content')
{{-- Top nav --}}
<header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
    <a href="/" class="flex items-center gap-2">
      <span class="w-8 h-8 rounded-lg bg-blue-600 text-white grid place-items-center font-black">C</span>
      <span class="leading-tight"><span class="block font-extrabold text-slate-900">CRM Office</span><span class="block text-[11px] text-slate-500">Business Management Platform</span></span>
    </a>
    <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-700">
      <a href="#" class="text-blue-600 font-semibold">Home</a>
      <a href="#fitur" class="hover:text-blue-600">Features</a>
      <a href="#alur" class="hover:text-blue-600">Solutions</a>
      <a href="#harga" class="hover:text-blue-600">Pricing</a>
      <a href="#portal" class="hover:text-blue-600">Resources</a>
    </nav>
    <div class="flex items-center gap-2">
      <a href="/admin" class="hidden sm:inline-flex text-sm font-semibold px-4 py-2 rounded-full border border-slate-200 hover:border-blue-600 hover:text-blue-600">Live Demo</a>
      <a href="/admin" class="text-sm font-semibold px-4 py-2 rounded-full bg-blue-600 text-white hover:bg-blue-700">Get Started →</a>
    </div>
  </div>
</header>

{{-- Hero --}}
<section class="relative overflow-hidden bg-gradient-to-b from-blue-50 via-white to-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-12 pb-10 grid lg:grid-cols-2 gap-10 items-center">
    <div>
      <span class="inline-flex items-center gap-1 text-xs font-semibold bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full">🚀 All-in-One Business Solution</span>
      <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold leading-[1.05] text-slate-900">CRM Office<br>Grow Your Business<br><span class="text-blue-600">Smarter &amp; Faster</span></h1>
      <p class="mt-4 text-slate-600">Kelola pelanggan, penjualan, proyek, keuangan, dan support dalam satu platform modern yang powerful dan mudah digunakan.</p>
      <ul class="mt-5 grid sm:grid-cols-2 gap-x-6 gap-y-2 text-sm text-slate-700">
        <li>✓ CRM &amp; Sales Management</li><li>✓ Helpdesk &amp; Support</li>
        <li>✓ Project Management</li><li>✓ Marketing Automation</li>
        <li>✓ Finance &amp; Invoicing</li><li>✓ AI Assistant</li>
      </ul>
      <div class="mt-6 flex gap-3">
        <a href="/admin" class="px-5 py-3 rounded-full bg-blue-600 text-white text-sm font-bold hover:bg-blue-700">🚀 Mulai Sekarang →</a>
        <a href="/admin" class="px-5 py-3 rounded-full border border-slate-300 text-sm font-bold hover:border-blue-600 hover:text-blue-600">▷ Lihat Demo</a>
      </div>
      <p class="mt-4 text-xs text-slate-500">Dipercaya oleh <b>10.000+</b> bisnis di seluruh Indonesia</p>
    </div>
    <div class="relative">
      <div class="absolute -inset-6 bg-gradient-to-tr from-blue-600 to-blue-400 rounded-[2rem] rotate-2 opacity-90"></div>
      <img src="{{ asset('marketing/landing/hero-dashboard.png') }}" alt="CRM Office Dashboard" class="relative rounded-2xl shadow-2xl border border-white w-full object-cover" onerror="this.style.display='none'">
    </div>
  </div>
  {{-- Trust bar --}}
  <div class="max-w-7xl mx-auto px-4 sm:px-6 pb-8">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 bg-blue-50/70 rounded-2xl p-4 text-center">
      <div><div class="font-extrabold text-slate-900">10K+</div><div class="text-xs text-slate-500">Happy Customers</div></div>
      <div><div class="font-extrabold text-slate-900">99.9%</div><div class="text-xs text-slate-500">Uptime Guarantee</div></div>
      <div><div class="font-extrabold text-slate-900">&lt; 200ms</div><div class="text-xs text-slate-500">Fast Performance</div></div>
      <div><div class="font-extrabold text-slate-900">Enterprise-Grade</div><div class="text-xs text-slate-500">Security</div></div>
    </div>
  </div>
</section>

{{-- Features --}}
<section id="fitur" class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
  <p class="text-center text-xs font-bold text-blue-600 tracking-widest">— Complete Business Management —</p>
  <h2 class="text-center text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Satu Platform, Semua Kebutuhan Bisnis Anda</h2>
  <p class="text-center text-slate-500 text-sm mt-2">Dari mendapatkan lead hingga laporan keuangan, semua terintegrasi dengan sempurna.</p>
  <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @php $cards = [
      ['CRM & Contacts','Kelola pelanggan dan prospek dengan mudah.','bg-blue-500'],
      ['Sales Management','Estimasi, proposal, dan kontrak profesional.','bg-green-500'],
      ['Project Management','Kelola proyek, tugas, dan timeline.','bg-violet-500'],
      ['Helpdesk & Support','Ticket, SLA dan knowledge base.','bg-orange-500'],
      ['Finance & Invoicing','Invoice, pembayaran, dan pengeluaran.','bg-emerald-500'],
      ['Marketing Tools','Landing page, blog, dan newsletter.','bg-pink-500'],
      ['AI Assistant','Draft proposal, ringkas tiket, dan banyak lagi.','bg-purple-500'],
      ['Keamanan Terdepan','RBAC, 2FA, dan audit log.','bg-green-600'],
      ['Laporan Lengkap','Analitik bisnis real-time.','bg-cyan-500'],
    ]; @endphp
    @foreach($cards as $c)
    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm hover:shadow-md transition">
      <span class="inline-block w-9 h-9 rounded-xl {{ $c[2] }} text-white grid place-items-center font-bold">•</span>
      <h3 class="mt-3 font-bold text-slate-900 text-sm">{{ $c[0] }}</h3>
      <p class="text-xs text-slate-500 mt-1">{{ $c[1] }}</p>
    </div>
    @endforeach
  </div>
</section>

{{-- Workflow --}}
<section id="alur" class="bg-blue-50/60 py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <p class="text-xs font-bold text-blue-600">— Alur Kerja yang Terintegrasi</p>
    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Dari Lead hingga<br>Loyal Customer</h2>
    <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
      @php $flows=[['Lead & Customer','Dapatkan prospek dari berbagai sumber'],['Proposal & Contract','Buat penawaran profesional'],['Project & Task','Kelola proyek dengan mudah'],['Invoice & Payment','Terima pembayaran lebih cepat'],['Customer Satisfaction','Bangun hubungan jangka panjang']]; @endphp
      @foreach($flows as $f)
      <div class="bg-white rounded-2xl p-5 text-center shadow-sm">
        <h3 class="font-bold text-sm text-slate-900">{{ $f[0] }}</h3>
        <p class="text-xs text-slate-500 mt-1">{{ $f[1] }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- Portal + Testimonial --}}
<section id="portal" class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid lg:grid-cols-2 gap-10 items-center">
  <img src="{{ asset('marketing/landing/portal.png') }}" alt="Customer Portal & Mobile" class="rounded-2xl shadow-lg w-full object-cover" onerror="this.style.display='none'">
  <div>
    <p class="text-xs font-bold text-blue-600">Untuk Pelanggan &amp; Tim Anda</p>
    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Customer Portal<br>&amp; Mobile Access</h2>
    <p class="text-sm text-slate-500 mt-2">Berikan pengalaman terbaik bagi pelanggan dengan portal modern dan aplikasi mobile.</p>
    <ul class="mt-4 space-y-2 text-sm text-slate-700"><li>✓ Lihat invoice &amp; riwayat pembayaran</li><li>✓ Pantau proyek dan tiket</li><li>✓ Akses kapan saja, di mana saja</li></ul>
  </div>
  <div class="lg:col-span-2 grid md:grid-cols-2 gap-6 items-center bg-slate-50 rounded-2xl p-6">
    <div class="text-5xl text-blue-600 font-black">“</div>
    <p class="text-sm text-slate-700 -mt-6">CRM Office benar-benar solusi lengkap untuk bisnis kami. Fitur-fiturnya sangat membantu dan dukungannya luar biasa!</p>
    <div class="flex items-center gap-3">
      <img src="{{ asset('marketing/landing/testimonial.png') }}" class="w-12 h-12 rounded-full object-cover" onerror="this.style.display='none'">
      <div><div class="font-bold text-sm">Budi Santoso</div><div class="text-xs text-slate-500">CEO, PT Maju Bersama • ★★★★★</div></div>
    </div>
  </div>
</section>

{{-- Pricing --}}
<section id="harga" class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
  <p class="text-center text-xs font-bold text-blue-600">— Paket Harga —</p>
  <h2 class="text-center text-2xl sm:text-3xl font-extrabold">Investasi Terbaik untuk Pertumbuhan Bisnis Anda</h2>
  <div class="mt-8 grid md:grid-cols-3 gap-4">
    <div class="rounded-2xl border p-6"><h3 class="font-bold">Starter</h3><p class="text-xs text-slate-500">Untuk bisnis kecil &amp; freelancer</p><p class="mt-2 text-2xl font-extrabold">Rp 499.000 <span class="text-sm font-normal">/bulan</span></p><a href="/admin" class="mt-4 block text-center border rounded-xl py-2.5 text-sm font-bold text-blue-600">Pilih Paket</a></div>
    <div class="rounded-2xl border-2 border-blue-600 p-6 relative"><span class="absolute -top-3 left-1/2 -translate-x-1/2 text-[11px] bg-blue-600 text-white px-3 py-1 rounded-full">Paling Populer</span><h3 class="font-bold">Professional</h3><p class="text-xs text-slate-500">Untuk tim yang berkembang</p><p class="mt-2 text-2xl font-extrabold">Rp 999.000 <span class="text-sm font-normal">/bulan</span></p><a href="/admin" class="mt-4 block text-center bg-blue-600 text-white rounded-xl py-2.5 text-sm font-bold">Mulai Sekarang</a></div>
    <div class="rounded-2xl border p-6"><h3 class="font-bold">Enterprise</h3><p class="text-xs text-slate-500">Untuk perusahaan besar</p><p class="mt-2 text-2xl font-extrabold">Rp 2.499.000 <span class="text-sm font-normal">/bulan</span></p><a href="/contact" class="mt-4 block text-center border rounded-xl py-2.5 text-sm font-bold text-blue-600">Hubungi Kami</a></div>
  </div>
</section>

{{-- CTA --}}
<section class="bg-gradient-to-r from-blue-800 to-blue-600 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-4">
    <div><h2 class="font-extrabold text-xl">Siap meningkatkan produktivitas bisnis Anda?</h2><p class="text-sm text-blue-100">Mulai sekarang juga dan rasakan perbedaannya!</p></div>
    <div class="flex gap-3"><a href="#" class="bg-green-500 px-5 py-3 rounded-full text-sm font-bold">Chat WhatsApp 0812 9605 2010 →</a><a href="/admin" class="border border-white/60 px-5 py-3 rounded-full text-sm font-bold">Lihat Demo</a></div>
  </div>
</section>
@endsection

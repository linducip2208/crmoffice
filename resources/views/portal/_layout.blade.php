<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? __('crm.portal.login') }} — {{ config('app.name', 'crmoffice') }}</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
@vite(['resources/css/app.css', 'resources/js/marketing.js'])
<style>
  :focus-visible { outline: 2px solid #059669; outline-offset: 2px; }
  .portal-table th { font-size: 11px; text-transform: uppercase; letter-spacing: .05em; }
  @media (max-width: 640px) { .portal-table-wrapper { overflow-x: auto; -webkit-overflow-scrolling: touch; } }
  /* Kompatibilitas view portal lama (Blade) — dipetakan ke palet emerald/stone */
  .container { max-width: 1100px; margin: 0 auto; }
  .card { background: #fff; border: 1px solid #e7e5e4; border-radius: 14px; padding: 24px; margin-bottom: 16px; box-shadow: 0 1px 2px rgba(28,25,23,.04); }
  .card h2 { font-size: 18px; font-weight: 700; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
  .muted { color: #78716c; font-size: 14px; }
  .input { width: 100%; padding: 10px 12px; border: 1.5px solid #d6d3d1; border-radius: 10px; font-size: 14px; background: #fff; }
  .input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,.14); }
  .label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; color: #44403c; }
  .field { margin-bottom: 14px; }
  .btn { display: inline-flex; align-items: center; justify-content: center; padding: 8px 16px; border-radius: 10px; font-weight: 600; font-size: 14px; text-decoration: none; border: none; cursor: pointer; }
  .btn-primary { background: linear-gradient(135deg,#10b981,#0d9488); color: #fff; }
  .btn-ghost { color: #57534e; background: transparent; }
  .btn-ghost:hover { background: #f5f5f4; }
  table { width: 100%; border-collapse: collapse; font-size: 14px; }
  th, td { text-align: left; padding: 10px; border-bottom: 1px solid #f5f5f4; }
  th { font-weight: 700; color: #78716c; font-size: 11px; text-transform: uppercase; letter-spacing: .05em; }
  .badge { display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
  .badge-paid,.badge-success { background: #ecfdf5; color: #047857; }
  .badge-sent,.badge-pending { background: #fef3c7; color: #92400e; }
  .badge-overdue,.badge-danger { background: #fee2e2; color: #b91c1c; }
  .badge-draft,.badge-info { background: #ecfdf5; color: #0f766e; }
  .empty { padding: 32px; text-align: center; color: #a8a29e; font-size: 14px; }
  .error { background: #fef2f2; color: #b91c1c; padding: 10px 14px; border-radius: 10px; font-size: 14px; margin-bottom: 14px; border: 1px solid #fecaca; }
  .auth-shell { min-height: 60vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
  .auth-card { background: #fff; border: 1px solid #e7e5e4; border-radius: 16px; padding: 32px; width: 100%; max-width: 440px; box-shadow: 0 4px 16px -4px rgba(28,25,23,.08); }
  .auth-card h1 { font-size: 22px; font-weight: 800; margin-bottom: 6px; letter-spacing: -.01em; }
  .auth-card p.muted { margin-bottom: 24px; }
</style>
</head>
<body class="font-sans bg-stone-50 text-stone-900 antialiased min-h-screen flex flex-col">
<a href="#portal-content" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:bg-white focus:px-3 focus:py-2 focus:rounded-lg focus:text-sm">Lewati ke konten</a>
@include('portal._announcement-banner')
@auth('portal')
<header class="sticky top-0 z-40 bg-white/90 border-b border-stone-200/80" style="backdrop-filter: blur(12px) saturate(180%);">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
    <a href="/portal" class="flex items-center gap-2.5 rounded-lg">
      <x-brand-logo :showWordmark="false" :size="30" />
      <span class="font-extrabold tracking-tight text-[17px]">{{ config('app.name', 'crmoffice') }}<span class="font-medium text-stone-400 text-sm ml-1.5">/ portal</span></span>
    </a>
    <nav class="hidden md:flex items-center gap-1 text-sm" aria-label="Navigasi portal">
      @php $cur = request()->route()->getName() ?? ''; @endphp
      <a href="{{ route('portal.home') }}" class="px-3 py-2 rounded-lg {{ str_starts_with($cur,'portal.home') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">{{ __('crm.dashboard.overview') }}</a>
      <a href="{{ route('portal.invoices.index') }}" class="px-3 py-2 rounded-lg {{ str_starts_with($cur,'portal.invoices') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">{{ __('crm.module.invoice') }}</a>
      <a href="{{ route('portal.statement') }}" class="px-3 py-2 rounded-lg {{ str_starts_with($cur,'portal.statement') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">Statement</a>
      <a href="{{ route('portal.projects.index') }}" class="px-3 py-2 rounded-lg {{ str_starts_with($cur,'portal.projects') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">{{ __('crm.module.project') }}</a>
      <a href="{{ route('portal.tickets.index') }}" class="px-3 py-2 rounded-lg {{ str_starts_with($cur,'portal.tickets') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">{{ __('crm.module.ticket') }}</a>
    </nav>
    <div class="flex items-center gap-2">
      <span class="hidden lg:inline text-sm text-stone-500 max-w-40 truncate">{{ auth('portal')->user()->full_name ?? auth('portal')->user()->email }}</span>
      <form method="POST" action="/portal/logout">@csrf<button type="submit" class="text-sm font-medium text-stone-600 hover:text-stone-900 px-3 py-2 rounded-lg hover:bg-stone-100 transition">{{ __('crm.action.logout') }}</button></form>
    </div>
  </div>
  <nav class="md:hidden border-t border-stone-200 bg-white px-4 py-2 flex gap-1 overflow-x-auto text-sm" aria-label="Navigasi portal mobile">
    <a href="{{ route('portal.home') }}" class="px-3 py-2 rounded-lg whitespace-nowrap {{ str_starts_with($cur,'portal.home') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600' }}">{{ __('crm.dashboard.overview') }}</a>
    <a href="{{ route('portal.invoices.index') }}" class="px-3 py-2 rounded-lg whitespace-nowrap {{ str_starts_with($cur,'portal.invoices') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600' }}">{{ __('crm.module.invoice') }}</a>
    <a href="{{ route('portal.statement') }}" class="px-3 py-2 rounded-lg whitespace-nowrap {{ str_starts_with($cur,'portal.statement') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600' }}">Statement</a>
    <a href="{{ route('portal.projects.index') }}" class="px-3 py-2 rounded-lg whitespace-nowrap {{ str_starts_with($cur,'portal.projects') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600' }}">{{ __('crm.module.project') }}</a>
    <a href="{{ route('portal.tickets.index') }}" class="px-3 py-2 rounded-lg whitespace-nowrap {{ str_starts_with($cur,'portal.tickets') ? 'text-emerald-700 bg-emerald-50 font-semibold' : 'text-stone-600' }}">{{ __('crm.module.ticket') }}</a>
  </nav>
</header>
@endauth
<main id="portal-content" class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
{!! $slot ?? '' !!}
@yield('content')
</main>
@auth('portal')
<footer class="border-t border-stone-200 bg-white">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 py-5 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[13px] text-stone-500">
    <span>&copy; {{ date('Y') }} {{ config('app.name', 'crmoffice') }}</span>
    <form method="POST" action="{{ route('portal.gdpr.export') }}" class="inline">@csrf<button type="submit" class="text-emerald-700 hover:text-emerald-900 font-medium underline underline-offset-2 rounded">Export Data Saya</button></form>
    <form method="POST" action="{{ route('portal.gdpr.delete') }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin mengajukan penghapusan akun? Data akan dihapus permanen dalam 30 hari.')">@csrf<button type="submit" class="text-red-700 hover:text-red-900 font-medium underline underline-offset-2 rounded">Hapus Akun</button></form>
  </div>
</footer>
@endauth
</body>
</html>

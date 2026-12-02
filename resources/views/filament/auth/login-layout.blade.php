@php
    $appName = $appName ?? config('app.name', 'crmoffice');
    $demoAccounts = $demoAccounts ?? [];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — {{ $appName }}</title>
    <meta name="description" content="Masuk ke panel administrasi {{ $appName }}.">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @vite(['resources/css/filament/admin/theme.css'])
    @filamentStyles
    <style>
        .fi-simple-layout, .fi-simple-main-ctn, .fi-simple-main { display: contents; }
        .fi-simple-main { width: 100%; max-width: 100% !important; padding: 0 !important; }
        .fi-layout-base { display: contents; }
        body { margin: 0; background: #fafaf9; }
        :focus-visible { outline: 2px solid #059669; outline-offset: 2px; border-radius: 4px; }
    </style>
</head>
<body class="font-sans bg-stone-50 text-stone-900 antialiased min-h-screen flex flex-col">

<a href="#login-form" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-[60] focus:bg-white focus:px-3 focus:py-2 focus:rounded-lg focus:text-sm">Lewati ke form login</a>

<header class="sticky top-0 z-50 bg-white/90 border-b border-stone-200/80" style="backdrop-filter: blur(12px) saturate(180%);">
  <div class="max-w-7xl mx-auto px-5 md:px-8 h-16 flex items-center justify-between">
    <x-brand-logo :showWordmark="true" :wordmark="$appName" />
    <div class="flex items-center gap-2">
      <a href="/portal" class="hidden sm:inline-flex text-sm font-medium text-stone-600 hover:text-stone-900 px-3 py-2 rounded-lg hover:bg-stone-100 transition">Portal Klien</a>
    </div>
  </div>
</header>

<main class="flex-1">
    <div class="min-h-[calc(100vh-200px)] grid lg:grid-cols-2 gap-0">
        {{-- Left: hero brand panel (tanpa logo duplikat — identitas tunggal di header) --}}
        <div class="hidden lg:flex relative bg-gradient-to-br from-emerald-700 via-emerald-800 to-teal-900 p-12 flex-col justify-between overflow-hidden">
            <div class="absolute inset-0 opacity-30"
                 style="background-image: radial-gradient(circle at 30% 20%, rgba(16,185,129,.45), transparent 50%), radial-gradient(circle at 70% 80%, rgba(13,148,136,.35), transparent 50%);"></div>

            <div class="relative text-white pt-8">
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-200/80 mb-4">Self-hostable Business CRM</p>
                <h2 class="text-5xl font-extrabold leading-tight mb-4 tracking-tight">Kelola Bisnis Tanpa Batas</h2>
                <p class="text-emerald-100/90 text-lg leading-relaxed mb-8 max-w-md">CRM self-hosted lengkap untuk agency, freelancer, dan SMB. Clients, leads, invoices, projects, tickets — semua dalam satu dashboard.</p>
                <ul class="grid grid-cols-3 gap-4 max-w-md list-none p-0 m-0">
                    <li class="bg-white/10 p-4 rounded-2xl ring-1 ring-white/10">
                        <div class="text-sm font-bold">CRM Lengkap</div>
                        <div class="text-xs text-emerald-100/70 mt-1">Leads → Client</div>
                    </li>
                    <li class="bg-white/10 p-4 rounded-2xl ring-1 ring-white/10">
                        <div class="text-sm font-bold">Self-Hosted</div>
                        <div class="text-xs text-emerald-100/70 mt-1">Data milikmu</div>
                    </li>
                    <li class="bg-white/10 p-4 rounded-2xl ring-1 ring-white/10">
                        <div class="text-sm font-bold">BYO Integrasi</div>
                        <div class="text-xs text-emerald-100/70 mt-1">Tanpa lock-in</div>
                    </li>
                </ul>
            </div>

            <div class="relative text-emerald-200/60 text-xs">
                &copy; {{ date('Y') }} {{ $appName }} &middot; Powered by Laravel
            </div>
        </div>

        {{-- Right: login form --}}
        <div class="flex items-center justify-center p-6 sm:p-8 lg:p-16" id="login-form">
            <div class="w-full max-w-md">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-stone-900 mb-2 tracking-tight">Masuk Admin</h1>
                <p class="text-stone-500 mb-8">Masuk ke panel administrasi {{ $appName }}.</p>

                <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 sm:p-7">
                    {{ $slot }}
                </div>

                @if (!empty($demoAccounts))
                <div class="mt-6 bg-stone-50 border border-stone-200 rounded-xl p-4 text-sm">
                    <div class="font-semibold text-stone-800 mb-2">Demo Login</div>
                    <div class="space-y-1 text-stone-600 text-xs font-mono">
                        @foreach ($demoAccounts as $account)
                            <div><span class="font-bold">{{ $account['role'] }}:</span> {{ $account['email'] }} / {{ $account['password'] }}</div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</main>

<footer class="bg-stone-950 text-stone-400 border-t border-stone-800">
  <div class="max-w-7xl mx-auto px-5 md:px-8 py-6">
    <div class="flex flex-wrap items-center justify-between gap-4 text-xs">
      <div>&copy; {{ date('Y') }} {{ $appName }}. Released under MIT License.</div>
      <div>
        <a href="/" class="hover:text-white transition rounded">Beranda</a>
      </div>
    </div>
  </div>
</footer>

@filamentScripts
</body>
</html>

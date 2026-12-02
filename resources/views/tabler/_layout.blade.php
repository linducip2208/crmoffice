<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Panel' }} — {{ config('app.name', 'crmoffice') }}</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link href="{{ asset('vendor/tabler/css/tabler.min.css') }}" rel="stylesheet">
    <style>
        :root {
            --tblr-primary: #E41F07;
            --tblr-primary-rgb: 228, 31, 7;
            --tblr-primary-fg: #ffffff;
            --tblr-primary-darken: #c11a06;
            --tblr-link-color: #E41F07;
            --tblr-link-hover-color: #c11a06;
        }
        .navbar-brand-logo {
            width: 32px; height: 32px; border-radius: 8px; flex: none;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 800; color: #fff; background: linear-gradient(135deg, #E41F07, #FFA201);
        }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible {
            outline: 2px solid #E41F07; outline-offset: 2px;
        }
        /* Mega-menu ala Tillora: grid 2 kolom link + panel pintasan merah */
        .t-mega { width: min(680px, calc(100vw - 2rem)); padding: 1rem; }
        .t-mega-grid { display: grid; grid-template-columns: 1fr 1fr 200px; gap: 1rem; }
        .t-mega-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #9D9D9D; margin: 0 0 0.35rem 0.5rem; }
        .t-mega-link { display: flex; align-items: center; gap: 0.6rem; padding: 0.45rem 0.5rem; border-radius: 8px; color: #1F2020; text-decoration: none; }
        .t-mega-link:hover { background: #fce9e6; color: #1F2020; }
        .t-mega-link.active { background: #fce9e6; color: #E41F07; font-weight: 600; }
        .t-mega-ico { width: 32px; height: 32px; border-radius: 8px; background: #F7F8F9; border: 1px solid #E8E8E8; display: inline-flex; align-items: center; justify-content: center; color: #454646; flex: none; }
        .t-mega-link:hover .t-mega-ico, .t-mega-link.active .t-mega-ico { background: #E41F07; border-color: #E41F07; color: #fff; }
        .t-mega-feature { border-radius: 10px; padding: 1rem; color: #fff; text-decoration: none; display: flex; flex-direction: column; gap: 0.35rem; background: linear-gradient(135deg, #E41F07 0%, #7f0d02 100%); }
        .t-mega-feature:hover { color: #fff; filter: brightness(1.05); }
        .t-mega-feature .t-mega-feature-title { font-weight: 800; font-size: 14px; }
        .t-mega-feature .t-mega-feature-text { font-size: 12px; color: rgba(255,255,255,0.8); }
        .t-mega-feature .t-mega-feature-cta { font-size: 13px; font-weight: 700; }
        @media (max-width: 767px) { .t-mega { width: auto; } .t-mega-grid { grid-template-columns: 1fr; } .t-mega-feature { display: none; } }
        .navbar .nav-link.active { color: #E41F07 !important; }
    </style>
    @stack('head')
</head>
<body>
<div class="page">
    <header class="navbar navbar-expand-md d-print-none" style="background:#ffffff;border-bottom:1px solid #E2E8F0">
        <div class="container-xl">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a href="{{ route('t.home') }}" class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                <span class="navbar-brand-logo" aria-hidden="true">c</span>
                <span>{{ config('app.name', 'crmoffice') }}</span>
                <span class="badge bg-red-lt ms-2">Tabler</span>
            </a>
            <div class="navbar-nav flex-row order-md-last">
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Menu pengguna">
                        <span class="avatar avatar-sm">{{ mb_substr(auth()->user()->name ?? '?', 0, 1) }}</span>
                        <span class="d-none d-xl-block ps-2">
                            <span>{{ auth()->user()->name }}</span>
                            <span class="mt-1 small text-secondary">{{ auth()->user()->getRoleNames()->first() ?? '—' }}</span>
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <a href="/admin" class="dropdown-item">Panel Filament</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button type="submit" class="dropdown-item">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="d-flex flex-column flex-md-row flex-fill align-items-stretch align-items-md-center">
                    <ul class="navbar-nav">
                        <li class="nav-item {{ request()->routeIs('t.home') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('t.home') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block"><x-ti name="layout-dashboard" class="icon" /></span>
                                <span class="nav-link-title">Dasbor</span>
                            </a>
                        </li>
                        @foreach (\App\Tabler\Registry::nav() as $group => $keys)
                            @php $visible = array_values(array_filter($keys, fn ($k) => \App\Tabler\Registry::allowed($k))); @endphp
                            @if ($visible)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#navbar-{{ Str::slug($group) }}" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                        <span class="nav-link-title">{{ $group }}</span>
                                    </a>
                                    <div class="dropdown-menu t-mega">
                                        @php
                                            $cols = collect($visible)->chunk((int) ceil(count($visible) / 2));
                                            $firstUrl = \App\Tabler\Registry::url($visible[0]);
                                        @endphp
                                        <div class="t-mega-grid">
                                            @foreach ($cols as $ci => $chunk)
                                                <div>
                                                    @if ($ci === 0)
                                                        <div class="t-mega-title">{{ $group }}</div>
                                                    @endif
                                                    @foreach ($chunk as $key)
                                                        @php $rcfg = \App\Tabler\Registry::get($key); @endphp
                                                        <a class="t-mega-link {{ request()->is('t/r/'.$key.'*') || ($key === 'clients' && request()->is('t/clients*')) ? 'active' : '' }}" href="{{ \App\Tabler\Registry::url($key) }}">
                                                            <span class="t-mega-ico"><x-ti name="{{ $rcfg['icon'] }}" class="icon" /></span>
                                                            <span>{{ $rcfg['title'] }}</span>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endforeach
                                            <a class="t-mega-feature" href="{{ $firstUrl }}">
                                                <span style="font-size:22px">⚡</span>
                                                <span class="t-mega-feature-title">Pintasan {{ $group }}</span>
                                                <span class="t-mega-feature-text">Buka halaman pertama grup ini untuk mulai bekerja.</span>
                                                <span class="t-mega-feature-cta">Buka →</span>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            @endif
                        @endforeach
                        @php $reportItems = array_filter(\App\Tabler\Registry::reports(), fn ($r) => auth()->user()?->can($r['perm'])); @endphp
                        @if ($reportItems)
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#navbar-laporan" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-title">Laporan</span>
                                </a>
                                <div class="dropdown-menu">
                                    @foreach ($reportItems as $rkey => $r)
                                        <a class="dropdown-item {{ request()->routeIs('t.reports.show') && request()->route('report') === $rkey ? 'active' : '' }}" href="{{ route('t.reports.show', $rkey) }}">
                                            <x-ti name="{{ $r['icon'] }}" class="icon dropdown-item-icon" /> {{ $r['title'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </li>
                        @endif
                        @foreach (\App\Tabler\Registry::extras() as $extra)
                            @if (($extra['gate'])())
                                <li class="nav-item {{ request()->routeIs($extra['route']) ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route($extra['route']) }}">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block"><x-ti name="{{ $extra['icon'] }}" class="icon" /></span>
                                        <span class="nav-link-title">{{ $extra['title'] }}</span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </header>
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">{{ $pretitle ?? 'Panel Tabler' }}</div>
                        <h2 class="page-title">{{ $title ?? 'Panel' }}</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        @yield('actions')
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container-xl">
                @if (session('success'))
                    <div class="alert alert-important alert-success alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div><x-ti name="circle-check" class="icon alert-icon" /></div>
                            <div>{{ session('success') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></a>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-important alert-danger alert-dismissible" role="alert" aria-live="assertive">
                        <div class="d-flex">
                            <div><x-ti name="alert-triangle" class="icon alert-icon" /></div>
                            <div>
                                <strong>Periksa kembali isian Anda.</strong>
                                <ul class="mb-0 mt-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></a>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
        <footer class="footer footer-transparent d-print-none">
            <div class="container-xl">
                <div class="row text-center align-items-center flex-row-reverse">
                    <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                        <ul class="list-inline list-inline-dots mb-0">
                            <li class="list-inline-item">Tabler v1.7.1 lokal (MIT)</li>
                            <li class="list-inline-item">PoC migrasi fondasi</li>
                        </ul>
                    </div>
                    <div class="col-lg-auto ms-lg-auto"></div>
                </div>
            </div>
        </footer>
    </div>
</div>
<script src="{{ asset('vendor/tabler/js/tabler.min.js') }}"></script>
@stack('scripts')
</body>
</html>

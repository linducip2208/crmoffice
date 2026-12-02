@php
    $appName = config('app.name', 'crmoffice');
    $demoAccounts = [
        ['role' => 'Owner',      'email' => 'owner@crmoffice.local',      'password' => 'password', 'scope' => 'Akses penuh: roles, providers, billing, audit log'],
        ['role' => 'Admin',      'email' => 'admin@crmoffice.local',      'password' => 'password', 'scope' => 'Semua modul kecuali manage roles & reveal secret'],
        ['role' => 'Sales',      'email' => 'sales@crmoffice.local',      'password' => 'password', 'scope' => 'Leads, clients, estimates, proposals, contracts'],
        ['role' => 'Project Mgr','email' => 'pm@crmoffice.local',         'password' => 'password', 'scope' => 'Projects, milestones, tasks, time entries, gantt'],
        ['role' => 'Support',    'email' => 'support@crmoffice.local',    'password' => 'password', 'scope' => 'Tickets, SLA, knowledge base, departments'],
        ['role' => 'Accountant', 'email' => 'accountant@crmoffice.local', 'password' => 'password', 'scope' => 'Invoices, payments, credit notes, expenses, reports'],
        ['role' => 'Staff',      'email' => 'staff@crmoffice.local',      'password' => 'password', 'scope' => 'Assigned tasks + own time entries'],
    ];
@endphp

@extends('marketing._layout', ['title' => 'Masuk — ' . $appName])

@section('content')
<div class="min-h-[calc(100vh-200px)] grid lg:grid-cols-2 gap-0 -mx-4">
    {{-- Left: hero brand panel (identitas tunggal ada di header marketing._layout) --}}
    <div class="hidden lg:flex relative bg-gradient-to-br from-emerald-700 via-emerald-800 to-teal-900 p-12 flex-col justify-between overflow-hidden rounded-2xl">
        <div class="absolute inset-0 opacity-30"
             style="background-image: radial-gradient(circle at 30% 20%, rgba(16,185,129,.45), transparent 50%), radial-gradient(circle at 70% 80%, rgba(13,148,136,.35), transparent 50%);"></div>

        <div class="relative text-white pt-4">
            <p class="text-xs font-bold uppercase tracking-widest text-emerald-200/80 mb-4">Self-hostable Business CRM</p>
            <h2 class="text-5xl font-extrabold leading-tight mb-4 tracking-tight">Kelola Bisnis Tanpa Batas</h2>
            <p class="text-emerald-100/90 text-lg leading-relaxed mb-8 max-w-md">CRM self-hosted lengkap untuk agency, freelancer, dan SMB. Clients, leads, invoices, projects, tickets — semua dalam satu dashboard.</p>
            <ul class="grid grid-cols-3 gap-4 max-w-md list-none p-0 m-0">
                <li class="bg-white/10 p-4 rounded-2xl ring-1 ring-white/10">
                    <div class="text-xs font-bold">CRM Lengkap</div>
                </li>
                <li class="bg-white/10 p-4 rounded-2xl ring-1 ring-white/10">
                    <div class="text-xs font-bold">Self-Hosted</div>
                </li>
                <li class="bg-white/10 p-4 rounded-2xl ring-1 ring-white/10">
                    <div class="text-xs font-bold">BYO Integrasi</div>
                </li>
            </ul>
        </div>

        <div class="relative text-emerald-200/50 text-xs">
            &copy; {{ date('Y') }} {{ $appName }} &middot; Powered by Laravel
        </div>
    </div>

    {{-- Right: login form --}}
    <div class="flex items-center justify-center p-6 sm:p-8 lg:p-16">
        <div class="w-full max-w-md">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-stone-900 mb-2 tracking-tight">Masuk</h1>
            <p class="text-stone-500 mb-8">Masuk ke dashboard {{ $appName }}.</p>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700" role="alert" aria-live="assertive">
                    @foreach ($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4" x-data="{ show: false, loading: false }" x-on:submit="loading = true">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700 mb-2">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           placeholder="email@example.com"
                           class="w-full px-4 py-3 bg-white border border-stone-300 rounded-xl focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 transition outline-none">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-stone-700 mb-2">Password</label>
                    <div class="relative">
                        <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full px-4 py-3 pr-12 bg-white border border-stone-300 rounded-xl focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 transition outline-none">
                        <button type="button" x-on:click="show = !show" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-stone-500 hover:text-stone-800 px-2 py-1 rounded">
                            <span x-text="show ? 'Sembunyi' : 'Lihat'"></span>
                        </button>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-stone-600 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="rounded border-stone-300 text-emerald-600 focus:ring-emerald-500">
                        Ingatkan saya
                    </label>
                    <span class="text-sm text-stone-400">Lupa password? Hubungi administrator</span>
                </div>
                <button type="submit" :disabled="loading" class="w-full py-3.5 bg-gradient-to-br from-emerald-600 to-teal-600 text-white font-semibold rounded-xl shadow-lg shadow-emerald-500/30 hover:brightness-105 active:scale-[0.98] transition disabled:opacity-60">
                    <span x-text="loading ? 'Memproses…' : 'Masuk →'"></span>
                </button>
            </form>

            <div class="my-8 flex items-center gap-3">
                <div class="flex-1 h-px bg-slate-200"></div>
                <span class="text-xs text-slate-400 uppercase tracking-wider">atau</span>
                <div class="flex-1 h-px bg-slate-200"></div>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-sm">
                <div class="font-semibold text-slate-800 mb-2">&#x1F9EA; Demo Login</div>
                <div class="space-y-1 text-slate-600 text-xs font-mono">
                    @foreach ($demoAccounts as $account)
                        <div><span class="font-bold">{{ $account['role'] }}:</span> {{ $account['email'] }} / {{ $account['password'] }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

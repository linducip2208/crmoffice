<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Verifikasi Dua Langkah · {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-stone-50 text-stone-900 min-h-screen flex items-center justify-center p-4 sm:p-6">
    <main class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-stone-200 p-6 sm:p-8">
        <div class="flex items-center gap-2.5 mb-4" aria-hidden="true">
            <span class="w-9 h-9 rounded-lg flex items-center justify-center text-white font-extrabold" style="background: linear-gradient(135deg,#10b981,#0d9488)">c</span>
            <span class="font-extrabold tracking-tight">{{ config('app.name') }}</span>
        </div>
        <h1 class="text-2xl font-extrabold tracking-tight mb-1">Verifikasi dua langkah</h1>
        <p class="text-sm text-stone-500 mb-6">Masukkan kode 6 digit dari aplikasi authenticator, atau kode pemulihan.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700" role="alert" aria-live="assertive">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('two-factor.verify') }}" class="space-y-4" x-data="{ loading: false }" x-on:submit="loading = true">
            @csrf
            <div>
                <label for="code" class="block text-sm font-medium text-stone-700 mb-1">Kode verifikasi</label>
                <input
                    id="code"
                    name="code"
                    inputmode="numeric"
                    autofocus
                    autocomplete="one-time-code"
                    required
                    maxlength="10"
                    class="w-full rounded-xl border-stone-300 focus:ring-emerald-500 focus:border-emerald-500 text-center tracking-[0.3em] text-lg font-mono"
                    placeholder="123 456"
                />
            </div>
            <button type="submit" :disabled="loading" class="w-full bg-gradient-to-br from-emerald-600 to-teal-600 hover:brightness-105 text-white font-semibold rounded-xl py-3 disabled:opacity-60 transition">
                <span x-text="loading ? 'Memverifikasi…' : 'Verifikasi'"></span>
            </button>
        </form>

        <form method="POST" action="{{ url('/admin/logout') }}" class="mt-4 text-center">
            @csrf
            <button type="submit" class="text-sm text-stone-500 hover:text-stone-800 rounded">Keluar</button>
        </form>
    </main>
</body>
</html>

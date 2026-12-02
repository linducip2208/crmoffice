@props(['url' => '/admin', 'src' => null, 'exists' => false, 'alt' => 'Screenshot'])

<div class="browser-chrome rounded-xl overflow-hidden bg-white border border-stone-200">
    {{-- Browser chrome bar --}}
    <div class="flex items-center gap-3 px-3.5 py-2.5 bg-stone-50 border-b border-stone-200">
        <div class="flex gap-1.5">
            <span class="w-2.5 h-2.5 rounded-full bg-stone-300"></span>
            <span class="w-2.5 h-2.5 rounded-full bg-stone-300"></span>
            <span class="w-2.5 h-2.5 rounded-full bg-stone-300"></span>
        </div>
        <div class="flex-1 max-w-md mx-auto px-3 py-1 bg-white rounded-md ring-1 ring-stone-200 text-[11px] font-mono text-stone-500 truncate text-center">
            {{ rtrim(config('app.url', 'https://crmoffice.app'), '/') }}{{ $url }}
        </div>
        <div class="text-stone-400 text-xs hidden md:block">⋯</div>
    </div>

    {{-- Screenshot if file exists, otherwise honest preview placeholder (no screenshot committed yet) --}}
    @if ($exists)
        <img src="{{ asset($src) }}" alt="{{ $alt }}" class="w-full block" loading="lazy">
    @else
        {{-- Ilustrasi pratinjau — bukan screenshot asli. Buka URL live untuk tampilan sebenarnya. --}}
        <div class="relative bg-gradient-to-br from-emerald-50 via-teal-50 to-stone-100 aspect-[16/10] flex flex-col items-center justify-center text-center px-8 py-10">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center shadow-lg shadow-emerald-600/20 mb-4" aria-hidden="true">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a2 2 0 012-2h12a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm2 4h12M8 3v4"/></svg>
            </div>
            <p class="text-base font-bold text-stone-800">{{ $alt }}</p>
            <p class="mt-1.5 text-sm text-stone-500 max-w-md leading-relaxed">Pratinjau ilustrasi — screenshot belum tersedia. Buka <span class="font-mono text-[13px] text-stone-700">{{ $url }}</span> untuk tampilan live aplikasi.</p>
        </div>
    @endif
</div>

@props(['size' => 32, 'rounded' => 'rounded-lg', 'showWordmark' => false, 'wordmark' => null])

@php
    $px = (int) $size;
    $wordmark = $wordmark ?? config('app.name', 'crmoffice');
@endphp

<span class="inline-flex items-center gap-2.5" role="img" aria-label="{{ $wordmark }} logo">
    <span class="{{ $rounded }} flex items-center justify-center font-extrabold text-white shadow-sm shadow-emerald-600/30 flex-shrink-0"
        style="width: {{ $px }}px; height: {{ $px }}px; font-size: {{ (int) ($px * 0.45) }}px; background: linear-gradient(135deg, #10b981 0%, #0d9488 100%);"
        aria-hidden="true">c</span>
    @if($showWordmark)
        <span class="font-extrabold tracking-tight text-stone-900" style="font-size: {{ (int) ($px * 0.55) }}px;">{{ $wordmark }}</span>
    @endif
</span>

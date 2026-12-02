{{-- Override: Tillora-style topbar + mega-menu (HTML diganti total, data dari navigasi Filament = modul kita). --}}
<div class="till-topbar-ctn" x-data="{ mobileOpen: false, openMenu: null }">
    @php
        $hasTenancy = filament()->hasTenancy();
        $navigation = filament()->getNavigation();
        $homeUrl = filament()->getHomeUrl() ?? url('/admin');
        $isHomeActive = request()->is(trim(parse_url($homeUrl, PHP_URL_PATH) ?? '/admin', '/'));
    @endphp

    {{-- ===== Baris 1: topbar (logo, search, aksi, user) ===== --}}
    <nav class="till-topbar">
        {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::TOPBAR_START) }}

        <div class="till-topbar-start">
            {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::TOPBAR_LOGO_BEFORE) }}
            <a href="{{ $homeUrl }}" class="till-brand">
                <x-filament-panels::logo />
            </a>
            {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::TOPBAR_LOGO_AFTER) }}
        </div>

        <div class="till-topbar-search">
            {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::GLOBAL_SEARCH_BEFORE) }}
            @if (filament()->isGlobalSearchEnabled() && filament()->getGlobalSearchPosition() === \Filament\Enums\GlobalSearchPosition::Topbar)
                @livewire(Filament\Livewire\GlobalSearch::class)
            @endif
            {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::GLOBAL_SEARCH_AFTER) }}
        </div>

        <div class="till-topbar-end">
            @if ($hasTenancy && filament()->hasTenantMenu())
                <x-filament-panels::tenant-menu teleport />
            @endif
            @if (filament()->auth()->check())
                @if (filament()->hasDatabaseNotifications() && filament()->getDatabaseNotificationsPosition() === \Filament\Enums\DatabaseNotificationsPosition::Topbar)
                    @livewire(filament()->getDatabaseNotificationsLivewireComponent(), [
                        'lazy' => filament()->hasLazyLoadedDatabaseNotifications(),
                    ])
                @endif
                @if (filament()->hasUserMenu() && filament()->getUserMenuPosition() === \Filament\Enums\UserMenuPosition::Topbar)
                    <x-filament-panels::user-menu />
                @endif
            @endif
            <button type="button" class="till-burger" x-on:click="mobileOpen = ! mobileOpen" aria-label="Buka menu navigasi">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>

        {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::TOPBAR_END) }}
    </nav>

    {{-- ===== Baris 2: nav horizontal + mega-menu (desktop) ===== --}}
    <nav class="till-navrow" aria-label="Navigasi utama">
        <ul class="till-navmenu">
            <li class="till-navitem">
                <a href="{{ $homeUrl }}" class="till-navlink {{ $isHomeActive ? 'till-active' : '' }}">
                    {{ \Filament\Support\generate_icon_html('tabler-layout-dashboard', size: \Filament\Support\Enums\IconSize::Medium) }}
                    <span>Dashboard</span>
                </a>
            </li>
            @php $tillTotal = count($navigation); $tillHalf = (int) ceil($tillTotal / 2); @endphp
            @foreach ($navigation as $group)
                @php
                    $groupLabel = $group->getLabel();
                    $groupItems = $group->getItems();
                    $isGroupActive = $group->isActive();
                    $chunks = $groupItems->chunk(5);
                    if ($chunks->count() > 3) { $chunks = $groupItems->chunk((int) ceil($groupItems->count() / 3)); }
                @endphp
                @if ($groupLabel && $groupItems->isNotEmpty())
                    <li class="till-navitem" x-on:mouseenter="openMenu = {{ $loop->index }}" x-on:mouseleave="openMenu = null">
                        <button
                            type="button"
                            class="till-navlink till-navbtn {{ $isGroupActive ? 'till-active' : '' }}"
                            x-on:click="openMenu = (openMenu === {{ $loop->index }} ? null : {{ $loop->index }})"
                            x-bind:aria-expanded="openMenu === {{ $loop->index }}"
                            aria-haspopup="true"
                        >
                            @if ($groupIcon = $group->getIcon())
                                {{ \Filament\Support\generate_icon_html($groupIcon, size: \Filament\Support\Enums\IconSize::Medium) }}
                            @endif
                            <span>{{ $groupLabel }}</span>
                            <svg class="till-caret" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div class="till-mega {{ $loop->index >= $tillHalf ? 'till-right' : 'till-left' }}" x-show="openMenu === {{ $loop->index }}" x-cloak x-on:click.away="openMenu = null" x-on:keydown.escape.window="openMenu = null" x-transition.opacity.duration.120ms>
                            <div class="till-mega-grid" style="--till-cols: {{ min($chunks->count(), 3) }};">
                                @foreach ($chunks as $ci => $chunk)
                                    <div class="till-mega-col">
                                        @if ($ci === 0)
                                            <div class="till-mega-title">{{ $groupLabel }}</div>
                                        @endif
                                        @foreach ($chunk as $item)
                                            @php $isItemActive = $item->isActive(); @endphp
                                            <a href="{{ $item->getUrl() }}" class="till-mega-link {{ $isItemActive ? 'till-active' : '' }}" @if ($item->shouldOpenUrlInNewTab()) target="_blank" @endif>
                                                <span class="till-mega-icon">{{ \Filament\Support\generate_icon_html($item->getIcon() ?? 'tabler-circle', size: \Filament\Support\Enums\IconSize::Large) }}</span>
                                                <span class="till-mega-text"><strong>{{ $item->getLabel() }}</strong></span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endforeach
                                <a class="till-mega-feature" href="{{ $groupItems->first()->getUrl() }}">
                                    <span class="till-mega-feature-icon">⚡</span>
                                    <span class="till-mega-feature-title">Pintasan {{ $groupLabel }}</span>
                                    <span class="till-mega-feature-text">Buka halaman pertama grup ini untuk mulai bekerja.</span>
                                    <span class="till-mega-feature-cta">Buka →</span>
                                </a>
                            </div>
                        </div>
                    </li>
                @endif
            @endforeach
        </ul>
    </nav>

    {{-- ===== Panel mobile ===== --}}
    <div class="till-mobile" x-show="mobileOpen" x-cloak x-transition.opacity.duration.150ms>
        <a href="{{ $homeUrl }}" class="till-mobile-link {{ $isHomeActive ? 'till-active' : '' }}">Dashboard</a>
        @foreach ($navigation as $group)
            @if ($group->getLabel() && $group->getItems()->isNotEmpty())
                <div class="till-mobile-group">{{ $group->getLabel() }}</div>
                @foreach ($group->getItems() as $item)
                    <a href="{{ $item->getUrl() }}" class="till-mobile-link {{ $item->isActive() ? 'till-active' : '' }}">{{ $item->getLabel() }}</a>
                @endforeach
            @endif
        @endforeach
    </div>
</div>

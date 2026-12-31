@props(['site', 'scope'])
@php
    $links = ['domains.index' => 'Kaart', 'applications.index' => 'Toepassingen', 'history.all' => 'Tijdlijn', 'study.index' => 'Mijn Leerhuis'];
@endphp
<header class="site-header" x-data="{ open: false }" @click.outside="open = false"
        @keydown.escape="if (open) { open = false; ($refs.toggle.offsetWidth ? $refs.toggle : $refs.more).focus() }" @focusout="if (!$el.contains($event.relatedTarget)) open = false">
    <div class="wide-page site-row">
        <a href="{{ route('home') }}" class="brand">
            <svg width="34" height="34" viewBox="0 0 34 34" stroke="var(--color-geel)" stroke-width="3" stroke-linecap="round" aria-hidden="true">
                <path d="M5 30V17M11 30V11M17 30V5M23 30V11M29 30V17"/>
            </svg>
            {{ $site['name'] }}
        </a>
        <button type="button" class="menu-toggle lg:hidden" x-ref="toggle" @click="open = !open" :aria-expanded="open" aria-controls="site-menu">
            Menu
        </button>
        <nav id="site-menu" aria-label="Hoofdnavigatie" :class="{ 'mobile-active': open }">
            @foreach ($links as $route => $label)
                <a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <form action="{{ route($scope ? 'search' : 'search.all') }}" method="get" role="search">
                <input id="site-search" type="search" name="q" value="{{ request('q') }}" placeholder="Zoeken"
                       aria-label="Zoeken in {{ $scope ?? 'alle domeinen' }}">
            </form>
            <button type="button" class="menu-toggle hidden lg:block" x-ref="more" @click="open = !open" :aria-expanded="open" aria-controls="more">Meer</button>
            <div id="more" class="site-more" x-show="open" x-cloak>
                <div x-data="musicLauncher('{{ route('music.player') }}')">
                    <button type="button" @click="open()" x-text="label">Studiemuziek</button>
                </div>
                <button type="button" x-data="{
                    mode: (() => { try { return localStorage.getItem('theme') || 'system' } catch { return 'system' } })(),
                    get label() { return { system: 'Thema: systeem', light: 'Thema: licht', dark: 'Thema: donker' }[this.mode] },
                    cycle() {
                        this.mode = { system: 'light', light: 'dark', dark: 'system' }[this.mode];
                        try { this.mode === 'system' ? localStorage.removeItem('theme') : localStorage.setItem('theme', this.mode) } catch {}
                        window.applyTheme();
                    }
                }" @click="cycle()" x-text="label"></button>
                <a href="{{ route('study.saved') }}">Notities en bladwijzers</a>
                <a href="{{ route('settings.edit') }}">Instellingen</a>
            </div>
        </nav>
    </div>
</header>

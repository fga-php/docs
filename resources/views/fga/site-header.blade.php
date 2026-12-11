@php
    $context = \App\Support\DocsContext::current();
    $tools = config('documentation.tools', []);
@endphp

<header class="fga-topbar" x-data="{ mobileOpen: false }">
    <div class="fga-topbar-inner">
        <a class="fga-brand" href="/" aria-label="FGA PHP home">
            <img src="/media/logo.jpg" alt="">
            <span>FGA PHP</span>
            <span class="fga-brand-sub">FGA / PHP</span>
        </a>

        <nav class="fga-topnav" aria-label="Primary navigation">
            <div class="fga-dropdown" x-data="{ open: false }" @click.away="open = false">
                <button type="button" class="fga-nav-dropdown" @click="open = ! open" :aria-expanded="open">
                    Tools
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="fga-dropdown-menu" x-show="open" x-cloak>
                    @foreach($tools as $slug => $tool)
                        <a href="/{{ $slug }}" @class(['is-active' => ($context['tool'] ?? null) === $slug])>
                            <span class="fga-dropdown-label">
                                @if(($tool['icon'] ?? null) && view()->exists('fga.icons.' . $tool['icon']))
                                    <span class="fga-dropdown-icon">@include('fga.icons.' . $tool['icon'])</span>
                                @endif
                                {{ $tool['name'] }}
                            </span>
                            <small>{{ $tool['status_label'] ?? '' }}</small>
                        </a>
                    @endforeach
                </div>
            </div>
            <a href="/guides/" @class(['is-active' => str_starts_with($page->getRouteKey(), 'guides')])>Guides</a>
            <a href="/packages/" @class(['is-active' => str_starts_with($page->getRouteKey(), 'packages')])>Packages</a>
            <a href="/contribute/" @class(['is-active' => str_starts_with($page->getRouteKey(), 'contribute')])>Contribute</a>
            <a href="https://github.com/fga-php" target="_blank" rel="noopener">GitHub</a>
        </nav>

        <div class="fga-top-actions">
            <a href="/search" class="fga-search-button" aria-label="Search the documentation">
                <span>Search</span>
            </a>
            <x-hyde::navigation.theme-toggle-button class="fga-theme-toggle"/>
            <button type="button" class="fga-menu-toggle" @click="mobileOpen = ! mobileOpen" aria-label="Toggle navigation">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="fga-mobile-menu" x-show="mobileOpen" x-cloak>
        @foreach($tools as $slug => $tool)
            <a href="/{{ $slug }}">
                <span class="fga-mobile-menu-label">
                    @if(($tool['icon'] ?? null) && view()->exists('fga.icons.' . $tool['icon']))
                        <span class="fga-mobile-menu-icon">@include('fga.icons.' . $tool['icon'])</span>
                    @endif
                    {{ $tool['name'] }}
                </span>
                <small>{{ $tool['status_label'] ?? '' }}</small>
            </a>
        @endforeach
        <a href="/guides/">Guides</a>
        <a href="/packages/">Packages</a>
        <a href="/contribute/">Contribute</a>
        <a href="https://github.com/fga-php" target="_blank" rel="noopener">GitHub</a>
    </div>
</header>

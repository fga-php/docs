@php
    $routeKey = $page->getRouteKey();
@endphp

<header class="fga-topbar">
    <div class="fga-topbar-inner">
        <a class="fga-brand" href="/" aria-label="FGA PHP home">
            <img src="/media/logo.jpg" alt="">
            <span>FGA PHP</span>
            <span class="fga-brand-sub">Manual</span>
        </a>

        <nav class="fga-topnav" aria-label="Primary navigation">
            <a href="/docs/index.html" @class(['is-active' => $routeKey === 'docs/index'])>Docs</a>
            <a href="/docs/integrations/index.html" @class(['is-active' => str_starts_with($routeKey, 'docs/integrations')])>Integrations</a>
            <a href="/docs/clients/index.html" @class(['is-active' => str_starts_with($routeKey, 'docs/clients')])>Clients</a>
            <a href="/docs/packages/index.html" @class(['is-active' => str_starts_with($routeKey, 'docs/packages')])>Packages</a>
            <a href="https://github.com/fga-php" target="_blank" rel="noopener">GitHub</a>
        </nav>

        <div class="fga-top-actions">
            <button type="button" class="fga-search-button" @click="searchWindowOpen = true" aria-label="Search the documentation">
                <span>Search</span>
                <kbd>/</kbd>
            </button>
            <x-hyde::navigation.theme-toggle-button class="fga-theme-toggle"/>
            <button type="button" class="fga-menu-toggle" @click="sidebarOpen = !sidebarOpen" aria-label="Toggle documentation navigation">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>
        </div>
    </div>
</header>

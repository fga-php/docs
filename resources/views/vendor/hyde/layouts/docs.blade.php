<!DOCTYPE html>
<html lang="{{ config('hyde.language', 'en') }}" class="scroll-smooth">
<head>
    @include('hyde::layouts.head')
</head>
<body id="hyde-docs" class="fga-docs" x-data="{ sidebarOpen: false, searchWindowOpen: false }"
      x-on:keydown.escape="searchWindowOpen = false; sidebarOpen = false"
      x-on:keydown.slash="searchWindowOpen = true">
    @include('hyde::components.skip-to-content-button')
    @include('fga.topbar')

    @php
        $docsContext = \App\Support\DocsContext::current();
        $breadcrumbs = \App\Support\DocsContext::breadcrumbs($docsContext);
    @endphp

    <div class="fga-shell">
        @include('fga.sidebar')

        <main id="content" class="fga-main">
            <div class="fga-content">
                @if($breadcrumbs !== [])
                    <nav class="fga-breadcrumb" aria-label="Breadcrumb">
                        @foreach($breadcrumbs as $crumb)
                            @if(! $loop->last && $crumb['url'])
                                <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                            @else
                                <span>{{ $crumb['label'] }}</span>
                            @endif
                            @if(! $loop->last)
                                <span class="fga-breadcrumb-sep">/</span>
                            @endif
                        @endforeach
                    </nav>
                @endif

                @include('hyde::components.docs.documentation-article')
            </div>

            @include('fga.toc')
        </main>
    </div>

    <div class="fga-sidebar-backdrop" x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"></div>

    @include('hyde::components.docs.search-modal')
    @include('hyde::layouts.scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const links = Array.from(document.querySelectorAll('.fga-toc a[href^="#"]'));
            if (!links.length) return;

            const linkFor = new Map();
            links.forEach((link) => {
                const id = decodeURIComponent(link.hash.slice(1));
                const heading = document.getElementById(id);
                if (heading) linkFor.set(heading, link);
            });

            if (!linkFor.size) return;

            const setActive = (active) => {
                links.forEach((link) => link.classList.toggle('is-active', link === active));
            };

            const observer = new IntersectionObserver((entries) => {
                const visible = entries
                    .filter((entry) => entry.isIntersecting)
                    .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                if (visible[0]) setActive(linkFor.get(visible[0].target));
            }, { rootMargin: '-15% 0px -70% 0px', threshold: [0, 1] });

            linkFor.forEach((link, heading) => observer.observe(heading));
            setActive(links[0]);
        });
    </script>
</body>
</html>

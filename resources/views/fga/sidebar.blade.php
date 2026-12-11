@php
    $context = \App\Support\DocsContext::current();
    $groups = \App\Support\DocsContext::sidebarGroups($context);
    $frameworks = \App\Support\DocsContext::frameworkOptions($context);
    $versions = \App\Support\DocsContext::versionOptions($context);
    $isDocs = \App\Support\DocsContext::isDocs($context);
    $toolName = $context['toolConfig']['name'] ?? null;
    $toolIcon = $context['toolConfig']['icon'] ?? null;
    $frameworkName = $context['frameworkConfig']['name'] ?? null;
    $versionLabel = $context['versionConfig']['label'] ?? null;
    $packageVersion = $context['versionConfig']['package_version'] ?? null;
    $sidebar = app('navigation.sidebar');
@endphp

<aside id="fga-sidebar" class="fga-sidebar" :class="sidebarOpen ? 'is-open' : ''">
    <div class="fga-sidebar-head">
        <span class="fga-kicker">
            @if($isDocs)
                @if($toolIcon && view()->exists('fga.icons.' . $toolIcon))
                    <span class="fga-kicker-icon">@include('fga.icons.' . $toolIcon)</span>
                @endif
                {{ $toolName }} / {{ $frameworkName }}
            @elseif(($context['type'] ?? null) === 'section')
                {{ $context['sectionConfig']['name'] }}
            @else
                Documentation
            @endif
        </span>
        <span class="fga-sidebar-meta">{{ $isDocs ? $versionLabel : 'FGA / PHP' }}</span>
    </div>

    @if($isDocs)
        <div class="fga-sidebar-selects">
            @if($frameworks)
                <div class="fga-select-wrap">
                    <span class="fga-select-label">Framework</span>
                    <div class="fga-select" x-data="{ open: false }" @click.away="open = false">
                        <button type="button" class="fga-select-trigger" @click="open = ! open" :aria-expanded="open">
                            <span class="fga-select-icon">@include('fga.icons.' . ($context['frameworkConfig']['icon'] ?? 'php'))</span>
                            <span class="fga-select-value">{{ $frameworkName }}</span>
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div class="fga-select-menu" x-show="open" x-cloak>
                            @foreach($frameworks as $framework)
                                <a href="{{ $framework['url'] }}" @class(['is-active' => $framework['active']])>
                                    <span class="fga-select-icon">@include('fga.icons.' . $framework['icon'])</span>
                                    <span>{{ $framework['name'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @if($versions)
                <div class="fga-select-wrap">
                    <span class="fga-select-label">Version</span>
                    <div class="fga-select" x-data="{ open: false }" @click.away="open = false">
                        <button type="button" class="fga-select-trigger" @click="open = ! open" :aria-expanded="open">
                            <span class="fga-select-value">{{ $versionLabel }}</span>
                            @if($packageVersion)
                                <span class="fga-select-version">{{ $packageVersion }}</span>
                            @endif
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div class="fga-select-menu" x-show="open" x-cloak>
                            @foreach($versions as $version)
                                <a href="{{ $version['url'] }}" @class(['is-active' => $version['active']])>
                                    <span>{{ $version['label'] }}</span>
                                    <small>{{ $version['packageVersion'] }}</small>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <a href="{{ \App\Support\DocsContext::toolHome($context) }}" class="fga-sidebar-tool-link">
            ← {{ $toolName }} home
        </a>
    @endif

    <nav aria-label="Documentation navigation">
        @if($groups !== [])
            @foreach($groups as $group)
                <div class="fga-nav-group">
                    <div class="fga-nav-group-title">{{ $group['label'] }}</div>
                    <ul class="fga-toc-list">
                        @foreach($group['items'] as $item)
                            <li>
                                <a href="{{ $item['url'] }}" @class(['fga-nav-link', 'is-active' => $item['active']]) @if($item['active']) aria-current="page" @endif>
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @else
            <div class="fga-nav-group">
                <div class="fga-nav-group-title">Explore</div>
                <ul class="fga-toc-list">
                    <li><a class="fga-nav-link" href="/melange">Melange</a></li>
                    <li><a class="fga-nav-link" href="/guides/">Guides</a></li>
                    <li><a class="fga-nav-link" href="/packages/">Packages</a></li>
                    <li><a class="fga-nav-link" href="/contribute/">Contribute</a></li>
                    <li><a class="fga-nav-link" href="/search">Search</a></li>
                </ul>
            </div>
        @endif
    </nav>

    @if($sidebar->hasFooter())
        <div class="fga-sidebar-foot">
            @include('hyde::components.docs.sidebar-footer-text')
        </div>
    @endif
</aside>

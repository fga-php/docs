@php
    $versions = is_array($framework['versions'] ?? null) ? $framework['versions'] : [];
    $latestKey = array_key_first($versions);
    $latest = $latestKey !== null ? $versions[$latestKey] : [];
    $docsUrl = "/{$toolSlug}/{$frameworkSlug}/" . ($latestKey ?? 'latest') . '/docs/';
    $version = $latest['package_version'] ?? '';
    $toolIcon = $tool['icon'] ?? null;
@endphp

<section class="fga-tool-hero">
    <div class="fga-tool-wrap">
        <div class="fga-tool-hero-inner">
            <div class="fga-tool-kicker">
                @if($toolIcon && view()->exists('fga.icons.' . $toolIcon))
                    <span class="fga-tool-kicker-icon">@include('fga.icons.' . $toolIcon)</span>
                @endif
                {{ $tool['name'] }} / {{ $framework['name'] }}
            </div>
            <h1 class="fga-tool-title">{{ $framework['name'] }} + {{ $tool['name'] }}</h1>
            <p class="fga-tool-lede">
                {{ $framework['name'] }} integration for {{ $tool['name'] }}.
                Package <code>{{ $framework['package'] }}</code>{{ $version !== '' ? ' at '.$version : '' }}.
            </p>
            <div class="fga-tool-meta">
                <span class="fga-status is-available">{{ $latest['label'] ?? 'latest' }}</span>
                @if($version !== '')
                    <span class="fga-status">{{ $version }}</span>
                @endif
            </div>
            <div class="fga-actions">
                <a class="fga-btn fga-btn-primary" href="{{ $docsUrl }}">Read the docs</a>
                <a class="fga-btn fga-btn-ghost" href="{{ $docsUrl }}installation">Installation</a>
            </div>
        </div>
    </div>
</section>

<section class="fga-page-section">
    <div class="fga-tool-wrap">
        <h2>What you get</h2>
        <p class="fga-section-lede">The {{ $framework['name'] }} layer keeps the framework ergonomics and the {{ $tool['name'] }} backend behind one contract.</p>
        <div class="fga-page-grid">
            @foreach($framework['features'] ?? [] as $feature)
                <div class="fga-panel">
                    <p>{{ $feature }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="fga-page-section">
    <div class="fga-tool-wrap">
        <div class="fga-page-grid">
            <div>
                <h2>Quick start</h2>
                <p class="fga-section-lede">The latest docs, from install to first check.</p>
                <pre class="fga-panel-code">@foreach($framework['quickstart'] ?? [] as $line){{ $line }}
@endforeach</pre>
            </div>
            <div>
                <h2>Documentation</h2>
                <p class="fga-section-lede">Start with the overview, then follow the path that fits your task.</p>
                <ul class="fga-link-list">
                    <li><a href="{{ $docsUrl }}">Documentation overview</a></li>
                    @foreach($framework['docs_links'] ?? [] as $link)
                        <li><a href="{{ $docsUrl }}{{ $link['path'] }}">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="fga-page-section">
    <div class="fga-tool-wrap">
        <div class="fga-page-grid">
            <div>
                <h2>Package</h2>
                <p class="fga-section-lede">{{ $framework['package'] }}</p>
                <ul class="fga-link-list">
                    <li><a href="{{ $framework['package_docs'] ?? '/packages/' }}">Package details</a></li>
                    <li><a href="/packages/fga">Core contracts</a></li>
                </ul>
            </div>
            <div>
                <h2>Tool</h2>
                <p class="fga-section-lede">Frameworks, packages, and canonical reading for {{ $tool['name'] }}.</p>
                <ul class="fga-link-list">
                    <li><a href="/{{ $toolSlug }}">{{ $tool['name'] }} home</a></li>
                    <li><a href="/guides/choose-your-stack">Choose your stack</a></li>
                    <li><a href="/guides/compatibility">Compatibility</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

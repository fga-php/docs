@php
    $frameworks = is_array($tool['frameworks'] ?? null) ? $tool['frameworks'] : [];
    $firstFramework = array_key_first($frameworks);
    $firstFrameworkConfig = $firstFramework !== null ? $frameworks[$firstFramework] : null;
    $firstVersion = $firstFrameworkConfig !== null ? array_key_first($firstFrameworkConfig['versions'] ?? []) : null;
    $docsUrl = $firstFramework !== null && $firstVersion !== null
        ? "/{$slug}/{$firstFramework}/{$firstVersion}/docs/"
        : "/guides/{$slug}";
    $status = ($tool['status'] ?? 'wanted') === 'available' ? 'is-available' : 'is-wanted';
    $toolIcon = $tool['icon'] ?? null;
@endphp

<section class="fga-tool-hero">
    <div class="fga-tool-wrap">
        <div class="fga-tool-hero-inner">
            <div class="fga-tool-kicker">FGA tool / {{ $tool['status_label'] }}</div>
            <div class="fga-tool-heading">
                @if($toolIcon && view()->exists('fga.icons.' . $toolIcon))
                    <span class="fga-tool-logo">@include('fga.icons.' . $toolIcon)</span>
                @endif
                <h1 class="fga-tool-title">{{ $tool['name'] }}</h1>
            </div>
            <p class="fga-tool-lede">{{ $tool['description'] }}</p>
            <div class="fga-tool-meta">
                <span class="fga-status {{ $status }}">{{ $tool['status_label'] }}</span>
                @if($frameworks)
                    <span class="fga-status">{{ count($frameworks) }} framework{{ count($frameworks) === 1 ? '' : 's' }}</span>
                @endif
            </div>
            <div class="fga-actions">
                <a class="fga-btn fga-btn-primary" href="{{ $docsUrl }}">
                    {{ $frameworks ? 'Read the docs' : 'Read the concept' }}
                </a>
                @if($frameworks)
                    <a class="fga-btn fga-btn-ghost" href="#frameworks">Browse frameworks</a>
                @else
                    <a class="fga-btn fga-btn-ghost" href="/contribute/adding-a-client">Build a client</a>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="fga-page-section" id="frameworks">
    <div class="fga-tool-wrap">
        <h2>Frameworks</h2>
        <p class="fga-section-lede">
            @if($frameworks)
                Pick the integration that matches how you build PHP applications.
            @else
                No PHP integration exists for {{ $tool['name'] }} yet. The concept and contribution path are ready.
            @endif
        </p>
        <div class="fga-page-grid">
            @forelse($frameworks as $frameworkSlug => $framework)
                @php
                    $versions = is_array($framework['versions'] ?? null) ? $framework['versions'] : [];
                    $latestVersion = array_key_first($versions);
                    $version = $latestVersion !== null ? $versions[$latestVersion] : [];
                @endphp
                <a class="fga-panel" href="/{{ $slug }}/{{ $frameworkSlug }}">
                    <span class="fga-panel-icon">@include('fga.icons.' . ($framework['icon'] ?? 'php'))</span>
                    <h3>{{ $framework['name'] }}</h3>
                    <p>{{ $framework['package'] ?? '' }}</p>
                    <span class="fga-panel-meta">
                        {{ $version['label'] ?? 'latest' }}
                        @if(! empty($version['package_version']))
                            · {{ $version['package_version'] }}
                        @endif
                    </span>
                </a>
            @empty
                <a class="fga-panel" href="/contribute/adding-a-client">
                    <h3>No framework integration yet</h3>
                    <p>{{ $tool['name'] }} needs a PHP client before framework packages can exist.</p>
                    <span class="fga-panel-meta">Add a client</span>
                </a>
            @endforelse
        </div>
    </div>
</section>

@if($tool['packages'] ?? [])
    <section class="fga-page-section">
        <div class="fga-tool-wrap">
            <h2>Packages</h2>
            <p class="fga-section-lede">The packages behind the {{ $tool['name'] }} integrations.</p>
            <div class="fga-page-grid">
                @foreach($tool['packages'] as $package)
                    <a class="fga-panel" href="{{ $package['url'] }}">
                        <h3>{{ $package['name'] }}</h3>
                        <p>{{ $package['description'] }}</p>
                        <span class="fga-panel-meta">{{ $package['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif

<section class="fga-page-section">
    <div class="fga-tool-wrap">
        <div class="fga-page-grid">
            <div>
                <h2>Canonical reading</h2>
                <p class="fga-section-lede">Go deeper at the source.</p>
                <ul class="fga-link-list">
                    @foreach($tool['links'] ?? [] as $link)
                        <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h2>Project</h2>
                <p class="fga-section-lede">The shared vocabulary and contribution path.</p>
                <ul class="fga-link-list">
                    <li><a href="/guides/">FGA guides</a></li>
                    <li><a href="/packages/">Package map</a></li>
                    <li><a href="/contribute/">Contribute</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

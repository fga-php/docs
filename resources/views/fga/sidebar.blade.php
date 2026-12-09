@php
    $sidebar = app('navigation.sidebar');
    $labels = [
        'start' => 'Start Here',
        'integrations' => 'Framework Integrations',
        'clients' => 'FGA Clients',
    ];
@endphp

<aside id="fga-sidebar" class="fga-sidebar" :class="sidebarOpen ? 'is-open' : ''">
    <div class="fga-sidebar-head">
        <span class="fga-kicker">Documentation</span>
        <span class="fga-sidebar-meta">FGA / PHP</span>
    </div>

    <nav aria-label="Documentation navigation">
        @if(! $sidebar->hasGroups())
            <ul class="fga-toc-list">
                @foreach ($sidebar->getItems() as $item)
                    @include('fga.sidebar-item', ['item' => $item])
                @endforeach
            </ul>
        @else
            @foreach ($sidebar->getItems() as $group)
                <div class="fga-nav-group">
                    <div class="fga-nav-group-title">{{ $labels[$group->getGroupKey()] ?? $group->getLabel() }}</div>
                    <ul class="fga-toc-list">
                        @foreach ($group->getItems() as $item)
                            @include('fga.sidebar-item', ['item' => $item])
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif
    </nav>

    @if($sidebar->hasFooter())
        <div class="fga-sidebar-foot">
            @include('hyde::components.docs.sidebar-footer-text')
        </div>
    @endif
</aside>

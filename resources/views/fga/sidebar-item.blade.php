<li>
    <a href="{{ $item->getLink() }}" @class(['fga-nav-link', 'is-active' => $item->isActive()]) @if($item->isActive()) aria-current="page" @endif>
        {{ $item->getLabel() }}
    </a>
</li>

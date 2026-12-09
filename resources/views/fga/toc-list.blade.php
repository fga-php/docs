<ul class="fga-toc-list">
    @foreach($items as $item)
        <li>
            <a href="#{{ $item['identifier'] }}">{{ $item['title'] }}</a>
            @if(! empty($item['children']))
                @include('fga.toc-list', ['items' => $item['children'], 'level' => $level + 1])
            @endif
        </li>
    @endforeach
</ul>

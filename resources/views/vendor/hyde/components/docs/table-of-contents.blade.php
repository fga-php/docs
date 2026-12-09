@props(['items', 'isChild' => false])

@if(! empty($items))
    <ul @class([$isChild ? 'pl-2' : 'table-of-contents pb-3'])>
        @foreach($items as $item)
            <li class="my-0.5">
                @if(isset($item['identifier']))
                    <a href="#{{ $item['identifier'] }}" class="-ml-8 pl-4 py-0.5 border-l border-gray-300/50 dark:border-gray-600/50 opacity-80 hover:opacity-100 hover:bg-gray-200/20 transition-all duration-300">
                        <span class="text-[85%] opacity-80">{{ $item['title'] }}</span>
                    </a>
                @endif

                @if(! empty($item['children']))
                    <x-hyde::docs.table-of-contents :items="$item['children']" :isChild="true" />
                @endif
            </li>
        @endforeach
    </ul>
@endif
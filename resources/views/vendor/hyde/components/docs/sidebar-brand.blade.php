<div id="sidebar-brand" class="flex items-center justify-between h-16 py-4 px-2">
    <strong class="px-2 text-gray-800 dark:text-gray-100">
        @if(DocumentationPage::home())
            <a href="{{ DocumentationPage::home() }}" class="flex items-center gap-2">
                <img src="/media/logo.jpg" alt="" class="h-8 w-8 rounded-md" style="margin-right:.5rem">
                <span>{{ $sidebar->getHeader() }}</span>
            </a>
        @else
            {{ $sidebar->getHeader() }}
        @endif
    </strong>
    <x-hyde::navigation.theme-toggle-button class="opacity-75 hover:opacity-100"/>
</div>

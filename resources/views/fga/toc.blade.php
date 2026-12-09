@php
    $toc = (new \Hyde\Framework\Actions\GeneratesTableOfContents((string) ($page->markdown ?? '')))->execute();
@endphp

@if($toc !== [])
    <aside class="fga-toc" aria-label="On this page">
        <div class="fga-toc-title">On this page</div>
        @include('fga.toc-list', ['items' => $toc, 'level' => 0])
    </aside>
@endif

@if ($paginator->hasPages())
    <nav class="mt-12 flex items-center justify-center gap-2" aria-label="{{ __('site.pagination.label') }}">
        @if ($paginator->onFirstPage())
            <span class="grid size-11 place-items-center rounded-full border border-line text-muted/50" aria-hidden="true"><x-glyph name="chevron-left" size="18" /></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="grid size-11 place-items-center rounded-full border border-line-strong hover:border-body" aria-label="{{ __('site.pagination.previous') }}"><x-glyph name="chevron-left" size="18" /></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-1 text-muted">…</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="grid size-11 place-items-center rounded-full bg-ink text-sm font-medium text-paper">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="grid size-11 place-items-center rounded-full border border-line-strong text-sm hover:border-body" aria-label="{{ __('site.pagination.page', ['page' => $page]) }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="grid size-11 place-items-center rounded-full border border-line-strong hover:border-body" aria-label="{{ __('site.pagination.next') }}"><x-glyph name="chevron-right" size="18" /></a>
        @else
            <span class="grid size-11 place-items-center rounded-full border border-line text-muted/50" aria-hidden="true"><x-glyph name="chevron-right" size="18" /></span>
        @endif
    </nav>
@endif

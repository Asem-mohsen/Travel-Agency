@props(['items' => [], 'light' => false])
{{-- $items: [label => url|null]. The home link is added first; the last item is the current page. --}}
@php
    $all = [__('site.nav.home') => lroute('home')] + $items;
    $schema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => collect($all)->keys()->map(fn ($label, $i) => array_filter([
        '@type' => 'ListItem', 'position' => $i + 1, 'name' => $label, 'item' => array_values($all)[$i] ?? url()->current(),
    ]))->all()];
@endphp
<nav aria-label="{{ __('site.nav.breadcrumbs') }}" {{ $attributes }}>
    <ol class="flex flex-wrap items-center gap-2 text-sm {{ $light ? 'text-white/75' : 'text-muted' }}">
        @foreach ($all as $label => $url)
            <li class="flex items-center gap-2">
                @if ($url && ! $loop->last)
                    <a href="{{ $url }}" class="hover:underline {{ $light ? 'hover:text-white' : 'hover:text-body' }}">{{ $label }}</a>
                    <x-glyph name="chevron-right" size="14" />
                @else
                    <span aria-current="page" class="{{ $light ? 'text-white' : 'text-body' }}">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@push('head')
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

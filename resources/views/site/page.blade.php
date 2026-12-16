@extends('layouts.site', ['seo' => ['title' => $page->meta_title ?: $page->title, 'description' => $page->meta_description ?: $page->intro]])

@section('content')
    <x-page-hero :title="$page->title" :subtitle="$page->intro" :crumbs="[$page->title => null]" />
    <article class="wrap py-12 md:py-16">
        <div class="prose-site max-w-3xl">{!! safe_html($page->body) !!}</div>
        <p class="mt-10 text-sm text-muted">{{ __('site.page.updated', ['date' => $page->updated_at->translatedFormat('j F Y')]) }}</p>
    </article>
@endsection

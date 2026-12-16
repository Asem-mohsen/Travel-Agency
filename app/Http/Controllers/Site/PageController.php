<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Review;
use App\Models\TeamMember;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('site.about', [
            'page' => $this->page('about'),
            'team' => TeamMember::query()->where('is_published', true)->with('media')->orderBy('sort_order')->get(),
            'reviewStats' => ['avg' => round((float) Review::visible()->avg('rating'), 1), 'count' => Review::visible()->count()],
            'active' => 'about',
        ]);
    }

    public function show(string $slug): View
    {
        return view('site.page', ['page' => $this->page($slug)]);
    }

    private function page(string $slug): Page
    {
        return Page::query()->where('slug', $slug)->where('status', 'published')->with('media')->firstOrFail();
    }
}

<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Destination;
use App\Models\Trip;
use App\Support\Locale;
use App\Support\SiteData;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SeoController extends Controller
{
    /** Every public page in both languages, each entry linking its translation. Cached for an hour. */
    public function sitemap(): Response
    {
        $xml = Cache::remember('site.sitemap', 3600, function () {
            $sitemap = Sitemap::create();

            $add = function (string $route, mixed $params = [], ?\DateTimeInterface $modified = null, float $priority = 0.6) use ($sitemap) {
                foreach (Locale::supported() as $locale) {
                    $url = Url::create(Locale::route($route, $params, $locale))->setPriority($priority);
                    if ($modified) {
                        $url->setLastModificationDate($modified);
                    }
                    foreach (Locale::supported() as $alt) {
                        $url->addAlternate(Locale::route($route, $params, $alt), $alt);
                    }
                    $sitemap->add($url);
                }
            };

            $add('home', priority: 1.0);
            foreach (['trips.index', 'activities.index', 'plan.create', 'about', 'reviews.index', 'contact'] as $route) {
                $add($route, priority: 0.8);
            }
            $add('privacy', priority: 0.2);
            $add('terms', priority: 0.2);

            Destination::published()->ordered()->get()->each(fn ($d) => $add('destinations.show', $d, $d->updated_at, 0.7));
            Trip::published()->get()->each(fn ($t) => $add('trips.show', $t, $t->updated_at, 0.9));
            Activity::published()->get()->each(fn ($a) => $add('activities.show', $a, $a->updated_at, 0.7));

            return $sitemap->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(SiteData $site): Response
    {
        $lines = $site->allowIndexing()
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /livewire', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}

<?php

namespace App\Observers;

use Illuminate\Support\Facades\Cache;

/** Drops the cached sitemap whenever catalog or homepage content changes. */
class ClearsSiteCache
{
    public function saved(): void
    {
        $this->clear();
    }

    public function deleted(): void
    {
        $this->clear();
    }

    public function restored(): void
    {
        $this->clear();
    }

    private function clear(): void
    {
        Cache::forget('site.sitemap');
    }
}

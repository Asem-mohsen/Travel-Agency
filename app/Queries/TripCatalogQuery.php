<?php

namespace App\Queries;

use App\Models\Trip;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Trips list filters. Everything lives in the query string so filtered pages can be shared and indexed:
 * ?q=&destination=&category[]=&duration=&price=&sort=
 */
class TripCatalogQuery
{
    public const PER_PAGE = 9;

    public const DURATIONS = ['1' => [1, 1], '2-4' => [2, 4], '5-7' => [5, 7], '8+' => [8, 365]];

    /** Price bands in EGP per person. */
    public const PRICES = ['under-10000' => [0, 9999.99], '10000-30000' => [10000, 30000], '30000-75000' => [30000.01, 75000], 'over-75000' => [75000.01, null]];

    public const SORTS = ['popular', 'price-asc', 'price-desc', 'duration', 'newest'];

    public function filters(Request $request): array
    {
        $categories = array_values(array_filter((array) $request->query('category', []), 'is_string'));

        return [
            'q' => mb_substr(trim((string) $request->query('q', '')), 0, 80),
            'destination' => (string) $request->query('destination', ''),
            'category' => $categories,
            'duration' => array_key_exists((string) $request->query('duration'), self::DURATIONS) ? (string) $request->query('duration') : '',
            'price' => array_key_exists((string) $request->query('price'), self::PRICES) ? (string) $request->query('price') : '',
            'sort' => in_array($request->query('sort'), self::SORTS, true) ? $request->query('sort') : 'popular',
        ];
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->query($filters)
            ->paginate(self::PER_PAGE)
            ->withQueryString();
    }

    public function query(array $filters): Builder
    {
        $query = Trip::query()->published()->with(['destinations', 'categories', 'media']);

        if ($filters['q'] !== '') {
            $term = '%'.mb_strtolower($filters['q']).'%';
            $query->where(fn (Builder $q) => $q
                ->whereRaw('LOWER(title) LIKE ?', [$term])
                ->orWhereRaw('LOWER(summary) LIKE ?', [$term])
                ->orWhereHas('destinations', fn (Builder $d) => $d->whereRaw('LOWER(name) LIKE ?', [$term])));
        }

        if ($filters['destination'] !== '') {
            $query->whereHas('destinations', fn (Builder $q) => $q->where('slug', $filters['destination']));
        }

        if ($filters['category'] !== []) {
            $query->whereHas('categories', fn (Builder $q) => $q->whereIn('slug', $filters['category']));
        }

        if ($filters['duration'] !== '') {
            $query->whereBetween('duration_days', self::DURATIONS[$filters['duration']]);
        }

        if ($filters['price'] !== '') {
            [$min, $max] = self::PRICES[$filters['price']];
            $price = 'COALESCE(discount_price, price)';
            $query->whereRaw("{$price} >= CAST(? AS DECIMAL(10,2))", [$min]);
            if ($max !== null) {
                $query->whereRaw("{$price} <= CAST(? AS DECIMAL(10,2))", [$max]);
            }
        }

        return match ($filters['sort']) {
            'price-asc' => $query->orderByRaw('COALESCE(discount_price, price) asc'),
            'price-desc' => $query->orderByRaw('COALESCE(discount_price, price) desc'),
            'duration' => $query->orderBy('duration_days')->orderBy('sort_order'),
            'newest' => $query->latest('published_at'),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('reviews_count'),
        };
    }

    public function activeCount(array $filters): int
    {
        return ($filters['destination'] !== '' ? 1 : 0) + count($filters['category'])
            + ($filters['duration'] !== '' ? 1 : 0) + ($filters['price'] !== '' ? 1 : 0);
    }
}

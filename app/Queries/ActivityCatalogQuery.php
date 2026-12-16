<?php

namespace App\Queries;

use App\Models\Activity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/** Activities list: ?category=&destination=&sort= */
class ActivityCatalogQuery
{
    public const PER_PAGE = 12;

    public const SORTS = ['popular', 'price-asc', 'price-desc'];

    public function filters(Request $request): array
    {
        return [
            'category' => (string) $request->query('category', ''),
            'destination' => (string) $request->query('destination', ''),
            'sort' => in_array($request->query('sort'), self::SORTS, true) ? $request->query('sort') : 'popular',
        ];
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = Activity::query()->published()->with(['destination', 'category', 'media'])
            ->when($filters['category'] !== '', fn (Builder $q) => $q->whereHas('category', fn ($c) => $c->where('slug', $filters['category'])))
            ->when($filters['destination'] !== '', fn (Builder $q) => $q->whereHas('destination', fn ($d) => $d->where('slug', $filters['destination'])));

        match ($filters['sort']) {
            'price-asc' => $query->orderByRaw('COALESCE(discount_price, price) asc'),
            'price-desc' => $query->orderByRaw('COALESCE(discount_price, price) desc'),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order'),
        };

        return $query->paginate(self::PER_PAGE)->withQueryString();
    }
}

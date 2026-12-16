<?php

namespace App\Models\Concerns;

use App\Enums\PublishStatus;
use Illuminate\Database\Eloquent\Builder;

trait HasPublishing
{
    public function scopePublished(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('status'), PublishStatus::Published)
            ->where(fn (Builder $q) => $q->whereNull($this->qualifyColumn('published_at'))
                ->orWhere($this->qualifyColumn('published_at'), '<=', now()));
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('is_featured'), true);
    }

    public function isPublished(): bool
    {
        return $this->status === PublishStatus::Published
            && ($this->published_at === null || $this->published_at->isPast());
    }

    /** Price a customer pays per unit: the discount when one is set. */
    public function effectivePrice(): float
    {
        return (float) ($this->discount_price ?: $this->price);
    }
}

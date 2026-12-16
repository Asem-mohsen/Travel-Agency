<?php

namespace App\Models\Concerns;

use App\Models\InternalNote;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * Shared by bookings, trip requests and contact inquiries: an assignee, staff notes,
 * and a history of status and assignee changes.
 */
trait HasSalesWorkflow
{
    use LogsActivity;

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function internalNotes(): MorphMany
    {
        return $this->morphMany(InternalNote::class, 'notable')->latest();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'assigned_to'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('sales');
    }

    /** Sales agents see records assigned to them or not assigned yet; other roles see everything. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->can(Permissions::SALES_VIEW_ALL)) {
            return $query;
        }

        return $query->where(fn (Builder $q) => $q->whereNull('assigned_to')->orWhere('assigned_to', $user->id));
    }
}

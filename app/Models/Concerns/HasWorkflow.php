<?php

namespace App\Models\Concerns;

use App\Enums\ContentStatus;
use App\Models\ContentRevision;
use App\Models\ReviewComment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Editorial workflow, scheduling and revision history for a content model.
 *
 * @mixin Model
 */
trait HasWorkflow
{
    public function initializeHasWorkflow(): void
    {
        $this->mergeCasts(['status' => ContentStatus::class, 'publish_at' => 'datetime', 'published_at' => 'datetime']);
    }

    /** Visible to the public: published, and the scheduled time (if any) has passed. */
    public function scopeLive(Builder $q): Builder
    {
        return $q->where($this->qualifyColumn('status'), ContentStatus::Published->value)
            ->where(fn (Builder $w) => $w->whereNull($this->qualifyColumn('publish_at'))->orWhere($this->qualifyColumn('publish_at'), '<=', now()));
    }

    public function isLive(): bool
    {
        return $this->status === ContentStatus::Published && (! $this->publish_at || $this->publish_at->isPast());
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function revisions(): MorphMany
    {
        return $this->morphMany(ContentRevision::class, 'revisionable')->orderByDesc('version');
    }

    public function reviewComments(): MorphMany
    {
        return $this->morphMany(ReviewComment::class, 'commentable')->latest('created_at');
    }

    /** Attributes captured in a revision snapshot. */
    public function revisionData(): array
    {
        return collect($this->getAttributes())
            ->except(['id', 'status', 'publish_at', 'published_at', 'owner_id', 'reviewer_id', 'created_at', 'updated_at', 'deleted_at'])
            ->map(fn ($v, $k) => $this->hasCast($k, ['array', 'json']) ? $this->{$k} : $v)
            ->all();
    }
}

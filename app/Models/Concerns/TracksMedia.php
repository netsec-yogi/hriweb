<?php

namespace App\Models\Concerns;

use App\Services\MediaUsageService;
use App\Support\MediaRenderer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Keeps media_usages in step with the images a record references (image columns, page sections,
 * galleries, images embedded in rich text) so the library can report usage and refuse unsafe deletes.
 *
 * @mixin Model
 */
trait TracksMedia
{
    public static function bootTracksMedia(): void
    {
        static::saved(function (Model $m) {
            app(MediaUsageService::class)->sync($m);
            if ($m->wasChanged(array_keys(MediaUsageService::COLUMNS))) {
                MediaRenderer::bump();
            }
        });
        static::deleted(function (Model $m) {
            // A soft-deleted page can be restored, so its images stay "in use" until it is purged.
            if (! in_array(SoftDeletes::class, class_uses_recursive($m), true) || $m->isForceDeleting()) {
                app(MediaUsageService::class)->forget($m);
            }
        });
    }
}

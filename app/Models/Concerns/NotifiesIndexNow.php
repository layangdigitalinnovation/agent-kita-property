<?php

namespace App\Models\Concerns;

use App\Support\IndexNow;

/**
 * Pings IndexNow when a public page is published, edited, renamed, unpublished
 * or deleted. Drafts that were never public are not sent.
 * The model defines indexNowRoute() and isPublicState().
 */
trait NotifiesIndexNow
{
    public static function bootNotifiesIndexNow(): void
    {
        static::saved(function ($model) {
            $ignored = ['updated_at', 'sort_order', 'priority_order'];
            if (! $model->wasRecentlyCreated && ! array_diff(array_keys($model->getChanges()), $ignored)) {
                return;
            }

            $before = $model->wasRecentlyCreated ? null : (clone $model)->setRawAttributes($model->getRawOriginal());
            $wasPublic = $before && $before->isPublicState();
            $isPublic = $model->isPublicState();

            $urls = [];
            if ($isPublic || $wasPublic) {
                $urls[] = $model->indexNowUrl($isPublic ? $model->slug : $before->slug);
            }
            if ($wasPublic && $before->slug !== $model->slug) {
                $urls[] = $model->indexNowUrl($before->slug);
            }
            self::queueIndexNow($urls);
        });

        static::deleted(function ($model) {
            if ($model->isPublicState()) {
                self::queueIndexNow([$model->indexNowUrl($model->slug)]);
            }
        });
    }

    public function indexNowUrl(string $slug): string
    {
        return rtrim((string) config('app.url'), '/') . route($this->indexNowRoute(), $slug, false);
    }

    private static function queueIndexNow(array $urls): void
    {
        if ($urls) {
            // Runs after the page has been returned to the admin.
            dispatch(fn () => IndexNow::submit($urls))->afterResponse();
        }
    }
}

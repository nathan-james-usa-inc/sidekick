<?php

namespace AlwaysOpen\Sidekick\Models\Traits;

use AlwaysOpen\Sidekick\Observers\CascadeUpdateObserver;

trait CascadeUpdate
{
    protected static function bootCascadeUpdate()
    {
        // Laravel 13 refuses to create a model while it's booting, which observe() does, so the observer is
        // added once the model has booted. Laravel versions without whenBooted() keep the old path.
        if (method_exists(static::class, 'whenBooted')) {
            static::whenBooted(static fn () => static::observe(CascadeUpdateObserver::class));
        } else {
            parent::observe(CascadeUpdateObserver::class);
        }
    }

    public function getRelationshipsToUpdate() : array
    {
        return [];
    }
}

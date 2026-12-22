<?php

namespace AlwaysOpen\Sidekick\Models\Traits;

use AlwaysOpen\Sidekick\Observers\OrderedObserver;
use AlwaysOpen\Sidekick\Scopes\OrderedScope;

trait Ordered
{
    public static string $_orderedColumn = 'sort_order';

    protected static function bootOrdered()
    {
        // Laravel 13 refuses to create a model while it's booting, which observe() does, so the observer is
        // added once the model has booted. Laravel versions without whenBooted() keep the old path.
        if (method_exists(static::class, 'whenBooted')) {
            static::whenBooted(static fn () => static::observe(OrderedObserver::class));
        } else {
            parent::observe(OrderedObserver::class);
        }

        static::addGlobalScope(new OrderedScope(self::$_orderedColumn));
    }
}

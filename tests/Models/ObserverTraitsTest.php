<?php

namespace AlwaysOpen\Sidekick\Tests\Models;

use AlwaysOpen\Sidekick\Models\Traits\CascadeUpdate;
use AlwaysOpen\Sidekick\Models\Traits\Ordered;
use AlwaysOpen\Sidekick\Scopes\OrderedScope;
use AlwaysOpen\Sidekick\Tests\TestCase;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Event;

/**
 * Both traits add an observer while the model boots. Laravel 13 throws if that creates a model instance before the
 * model has finished booting, so these check that the models can be created and are observed on every version.
 */
class ObserverTraitsTest extends TestCase
{
    public function test_a_model_using_ordered_boots_with_its_observer_and_scope(): void
    {
        $model = new class extends Model {
            use Ordered;
        };

        foreach (['saving', 'creating', 'updating'] as $event) {
            self::assertTrue(Event::hasListeners("eloquent.{$event}: " . $model::class), $event);
        }
        self::assertTrue($model::hasGlobalScope(OrderedScope::class));
    }

    public function test_a_model_using_cascade_update_boots_with_its_observer(): void
    {
        $model = new class extends Model {
            use CascadeUpdate;
        };

        foreach (['saved', 'deleted'] as $event) {
            self::assertTrue(Event::hasListeners("eloquent.{$event}: " . $model::class), $event);
        }
    }
}

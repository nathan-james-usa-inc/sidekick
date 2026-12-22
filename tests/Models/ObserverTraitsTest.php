<?php

namespace AlwaysOpen\Sidekick\Tests\Models;

use AlwaysOpen\Sidekick\Scopes\OrderedScope;
use AlwaysOpen\Sidekick\Tests\Models\Fixtures\CascadeUpdateModel;
use AlwaysOpen\Sidekick\Tests\Models\Fixtures\OrderedModel;
use AlwaysOpen\Sidekick\Tests\TestCase;
use Illuminate\Support\Facades\Event;

/**
 * Both traits add an observer while the model boots. Laravel 13 throws if that creates a model instance before the
 * model has finished booting, so these check that the models can be created and are observed on every version.
 *
 * The models are named classes: an anonymous class's name contains its file path, and the dots in it break the
 * dot-notation lookup that hasGlobalScope() uses.
 */
class ObserverTraitsTest extends TestCase
{
    public function test_a_model_using_ordered_boots_with_its_observer_and_scope(): void
    {
        new OrderedModel();

        foreach (['saving', 'creating', 'updating'] as $event) {
            self::assertTrue(Event::hasListeners("eloquent.{$event}: " . OrderedModel::class), $event);
        }
        self::assertTrue(OrderedModel::hasGlobalScope(OrderedScope::class));
    }

    public function test_a_model_using_cascade_update_boots_with_its_observer(): void
    {
        new CascadeUpdateModel();

        foreach (['saved', 'deleted'] as $event) {
            self::assertTrue(Event::hasListeners("eloquent.{$event}: " . CascadeUpdateModel::class), $event);
        }
    }
}

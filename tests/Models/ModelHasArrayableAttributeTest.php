<?php

namespace AlwaysOpen\Sidekick\Tests\Models;

use AlwaysOpen\Sidekick\Models\Traits\ModelHasArrayableAttribute;
use Illuminate\Database\Eloquent\Model;
use PHPUnit\Framework\TestCase;

class ModelHasArrayableAttributeTest extends TestCase
{
    public function test_it_checks_the_attributes_in_eloquent_array_output(): void
    {
        $model = new class extends Model {
            use ModelHasArrayableAttribute;
        };
        $model->setRawAttributes(['visible' => null, 'secret' => 'hidden value']);
        $model->setHidden(['secret']);

        self::assertTrue($model->hasArrayableAttribute('visible'));
        self::assertFalse($model->hasArrayableAttribute('secret'));
        self::assertFalse($model->hasArrayableAttribute('missing'));
        self::assertSame('hidden value', $model->getAttribute('secret'));
    }
}

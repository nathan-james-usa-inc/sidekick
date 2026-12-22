<?php

namespace AlwaysOpen\Sidekick\Tests\Models\Fixtures;

use AlwaysOpen\Sidekick\Models\Traits\Ordered;
use Illuminate\Database\Eloquent\Model;

class OrderedModel extends Model
{
    use Ordered;
}

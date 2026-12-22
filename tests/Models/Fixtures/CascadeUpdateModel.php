<?php

namespace AlwaysOpen\Sidekick\Tests\Models\Fixtures;

use AlwaysOpen\Sidekick\Models\Traits\CascadeUpdate;
use Illuminate\Database\Eloquent\Model;

class CascadeUpdateModel extends Model
{
    use CascadeUpdate;
}

<?php

namespace AlwaysOpen\Sidekick\Models\Traits;

trait ModelHasArrayableAttribute
{
    public function hasArrayableAttribute(string $attribute): bool
    {
        return array_key_exists($attribute, $this->attributesToArray());
    }
}

<?php

namespace App\Models\Concerns;

trait HasLocalizedContent
{
    public function localized(string $attribute): ?string
    {
        $value = app()->getLocale() === 'bn'
            ? $this->getAttribute($attribute.'_bn')
            : null;

        $value = filled($value) ? $value : $this->getAttribute($attribute);

        return is_string($value) ? $value : null;
    }
}

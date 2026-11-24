<?php

namespace Uwuzu\Components\Helper\Traits;

trait FilterClasses
{
    public static function FilterClasses(array $argument): ?string
    {
        $classes = array_filter(
            $argument,
            fn ($value) => is_string($value) && $value !== '',
        );
        $classString = implode(' ', $classes);

        return $classString !== '' ? $classString : null;
    }
}

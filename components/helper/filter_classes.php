<?php

declare(strict_types=1);

namespace Uwuzu\Components\Helper;

trait FilterClasses
{
    public static function FilterClasses(array $argument): ?string
    {
        $classes = array_filter(
            $argument,
            fn ($value) => is_string($value) && $value !== '',
        );
        $classString = implode(' ', $classes);

        if ($classString === '') {
            return null;
        } else {
            return $classString;
        }
    }
}

<?php

declare(strict_types=1);

namespace Uwuzu\Components\Helper;

trait FilterAttributes
{
    public static function FilterAttributes(array $argument): ?string
    {
        $attributes = array_filter(
            $argument,
            fn ($value) => !is_null($value) && $value !== false,
        );
        $attributeString = implode(' ', array_map(
            static function ($value, $key) {
                if (is_bool($value)) {
                    return $key;
                } else {
                    return "{$key}='{$value}'";
                }
            },
            $attributes,
            array_keys($attributes),
        ));

        if ($attributeString === '') {
            return null;
        } else {
            return $attributeString;
        }
    }
}

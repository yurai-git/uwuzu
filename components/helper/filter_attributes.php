<?php

function filter_attributes(array $argument): string
{
    $attributes = array_filter(
        $argument,
        fn ($value, $key) => !is_null($value) && $value !== false,
        ARRAY_FILTER_USE_BOTH,
    );
    $attributeString = implode(' ', array_map(
        static function ($value, $key) {
            if (is_bool($value)) {
                return "{$key}";
            } else {
                return "{$key}='{$value}'";
            }
        },
        $attributes,
        array_keys($attributes),
    ));

    return $attributeString;
}

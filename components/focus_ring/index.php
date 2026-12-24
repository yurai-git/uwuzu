<?php

declare(strict_types=1);

namespace Uwuzu\Components;

use Uwuzu\Components\Helper;

class FocusRing
{
    public static function create(
        mixed ...$args,
    ): void {
        echo self::getCreate(...$args);
    }

    public static function getCreate(
        ?string $childName = null,
        string $semanticName = 'uwuzu-focus-ring',
    ): string {
        $classes = Helper::FilterClasses([
            'uwuzu-component',
            $semanticName,
            $childName,
        ]);

        $attributes = Helper::FilterAttributes([
            'aria-hidden' => 'true',
            'class' => $classes,
        ]);

        return "<div {$attributes}></div>";
    }
}

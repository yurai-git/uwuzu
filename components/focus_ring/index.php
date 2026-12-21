<?php

namespace Uwuzu\Components;

use Uwuzu\Components\Helper;

class FocusRing
{
    public static function create(
        ?string $childName = null,
        string $semanticName = 'uwuzu-focus-ring',
    ): void {
        $classes = Helper::FilterClasses([
            'uwuzu-component',
            $childName,
            $semanticName,
        ]);

        $attributes = Helper::FilterAttributes([
            'aria-hidden' => 'true',
            'class' => $classes,
        ]);

        echo "<div {$attributes}></div>";
    }
}

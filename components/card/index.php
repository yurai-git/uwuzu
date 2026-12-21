<?php

namespace Uwuzu\Components;

use Uwuzu\Components\Helper;
use Uwuzu\Components\Card\Color;

require_once __DIR__ . '/enumerations.php';

class Card
{
    private static array $stack = [];

    public static function start(
        ?string $ariaLabel = null,
        bool $bypassSanitization = false,
        Color $color = Color::Outlined,
        string $semanticName = 'uwuzu-card',
    ): void {
        $ariaLabel = (!is_null($ariaLabel)) ? htmlspecialchars($ariaLabel) : null;
        $color = $color->value;
        $semanticName = htmlspecialchars($semanticName);

        $classes = Helper::FilterClasses([
            'uwuzu-component',
            "{$semanticName}",
            "{$semanticName}--color-{$color}",
        ]);

        $attributes = Helper::FilterAttributes([
            'aria-label' => (!is_null($ariaLabel)) ? $ariaLabel : null,
            'class' => $classes,
        ]);
        $element = 'div';

        $result = (object)[
            'attributes' => $attributes,
            'bypassSanitization' => $bypassSanitization,
            'element' => $element,
            'semanticName' => $semanticName,
        ];
        self::$stack[] = $result;

        ob_start();
    }

    public static function end(): void
    {
        $stack = array_pop(self::$stack);

        $rootStart = implode(' ', [$stack->element, $stack->attributes]);
        $innerContent = ($stack->bypassSanitization) ? ob_get_clean() : htmlspecialchars(ob_get_clean());
        $rootEnd = $stack->element;

        $result = <<<EOT
        <{$rootStart}>
            {$innerContent}
        </{$rootEnd}>
        EOT;

        echo $result;
    }
}

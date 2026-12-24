<?php

declare(strict_types=1);

namespace Uwuzu\Components;

use Uwuzu\Components\Helper;
use Uwuzu\Components\Card\Color;

require_once __DIR__ . '/enumerations.php';

class Card
{
    private static array $stack = [];

    public static function end(): void
    {
        echo self::getEnd();
    }

    public static function start(
        ?string $ariaLabel = null,
        bool $bypassSanitization = false,
        Color $color = Color::Outlined,
        string $semanticName = 'uwuzu-card',
    ): void {
        $ariaLabel = Helper::EscapeHtml(string: $ariaLabel);
        $color = $color->value;
        $semanticName = Helper::EscapeHtml(string: $semanticName);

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

    public static function getEnd(): string
    {
        $content = Helper::MinifyHtml(ob_get_clean());
        $stack = array_pop(self::$stack);

        $rootStart = implode(' ', [$stack->element, $stack->attributes]);
        $innerContent = Helper::EscapeHtml(bypassSanitization: $stack->bypassSanitization, string: $content);
        $rootEnd = $stack->element;

        $result = implode('', [
            "<{$rootStart}>",
            $innerContent,
            "</{$rootEnd}>",
        ]);

        return $result;
    }
}

<?php

declare(strict_types=1);

namespace Uwuzu\Components;

use Uwuzu\Components\Button\Color;
use Uwuzu\Components\Button\Error;
use Uwuzu\Components\Button\Size;
use Uwuzu\Components\Helper;

require_once __DIR__ . '/enumerations.php';

class Button
{
    private static array $stack = [];

    public static function create(
        mixed ...$args,
    ): void {
        echo self::getCreate(...$args);
    }

    public static function end(): void
    {
        echo self::getEnd();
    }

    public static function getCreate(
        mixed ...$args,
    ): string {
        $args['bypassSanitization'] = false;

        self::start(...$args);
        return self::getEnd();
    }

    public static function start(
        ?string $ariaLabel = null,
        bool $bypassSanitization = false,
        Color $color = Color::Filled,
        bool $disabled = false,
        bool $download = false,
        Error $error = Error::None,
        ?string $href = null,
        ?string $icon = null,
        ?string $label = null,
        ?string $rel = null,
        string $semanticName = 'uwuzu-button',
        Size $size = Size::Medium,
        bool $softDisabled = false,
        ?string $target = null,
        string $type = 'submit',
    ): void {
        $ariaLabel = Helper::EscapeHtml(string: $ariaLabel);
        $color = $color->value;
        $error = $error->value;
        $href = Helper::EscapeHtml(string: $href);
        $icon = Helper::EscapeHtml(string: $icon);
        $label = Helper::EscapeHtml(string: $label);
        $rel = Helper::EscapeHtml(string: $rel);
        $semanticName = Helper::EscapeHtml(string: $semanticName);
        $size = $size->value;
        $target = Helper::EscapeHtml(string: $target);
        $type = Helper::EscapeHtml(string: $type);

        $state = ($disabled || $softDisabled) ? 'disabled' : 'enabled';

        $classes = Helper::FilterClasses([
            'uwuzu-component',
            "{$semanticName}",
            "{$semanticName}--color-{$color}",
            "{$semanticName}--error-{$error}",
            "{$semanticName}--size-{$size}",
            "{$semanticName}--state-{$state}",
        ]);

        $inner = self::inner(
            icon: $icon,
            label: $label,
            semanticName: $semanticName,
        );

        if (!is_null($href)) {
            $attributes = Helper::FilterAttributes([
                'aria-disabled' => ($disabled || $softDisabled) ? 'true' : null,
                'aria-label' => (!is_null($ariaLabel)) ? $ariaLabel : null,
                'class' => $classes,
                'download' => $download,
                'href' => $href,
                'onclick' => $softDisabled ? 'return false;' : null,
                'rel' => (!is_null($rel)) ? $rel : null,
                'style' => ($disabled || $softDisabled) ? 'pointer-events: none;' : null,
                'tabindex' => $disabled ? '-1' : null,
                'target' => (!is_null($target)) ? $target : null,
            ]);
            $element = 'a';
        } else {
            $attributes = Helper::FilterAttributes([
                'aria-disabled' => $softDisabled ? 'true' : null,
                'aria-label' => (!is_null($ariaLabel)) ? $ariaLabel : null,
                'class' => $classes,
                'disabled' => $disabled,
                'onclick' => $softDisabled ? 'return false;' : null,
                'type' => $type,
            ]);
            $element = 'button';
        }

        $result = (object)[
            'attributes' => $attributes,
            'bypassSanitization' => $bypassSanitization,
            'element' => $element,
            'inner' => $inner,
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
        $containerStart = implode(' ', ['div', "class='{$stack->semanticName}__container'"]);
        $innerContent = Helper::EscapeHtml(bypassSanitization: $stack->bypassSanitization, string: $content);
        $inner = $stack->inner;
        $focusRing = FocusRing::getCreate(childName: "{$stack->semanticName}__focus-ring");

        $containerEnd = 'div';
        $rootEnd = $stack->element;

        $result = implode('', [
            "<{$rootStart}>",
            "<{$containerStart}>",
            $innerContent,
            $inner,
            $focusRing,
            "</{$containerEnd}>",
            "</{$rootEnd}>",
        ]);

        return $result;
    }

    private static function inner(
        ?string $icon,
        ?string $label,
        string $semanticName,
    ): string {
        $inner = array_filter([
            !is_null($icon) ? "<div aria-hidden='true' class='{$semanticName}__icon'><svg><use href='{$icon}' /></svg></div>" : null,
            !is_null($label) ? "<div class='{$semanticName}__label'>{$label}</div>" : null,
        ]);

        return implode('', $inner);
    }
}

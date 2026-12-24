<?php

declare(strict_types=1);

namespace Uwuzu\Components\Helper;

trait MinifyHtml
{
    public static function MinifyHtml(string $string): ?string
    {
        $result = preg_replace('/>\s+</m', '><', str_replace(["\r", "\n"], '', preg_replace('/^\s+|\s+$/m', '', $string)));

        if ($result === '') {
            return null;
        } else {
            return $result;
        }
    }
}

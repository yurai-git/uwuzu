<?php

declare(strict_types=1);

namespace Uwuzu\Components\Helper;

trait EscapeHtml
{
    public static function EscapeHtml(
        bool $bypassSanitization = false,
        ?string $string = null,
    ): ?string {
        if (is_null($string) || $bypassSanitization) {
            return $string;
        } else {
            return htmlspecialchars($string, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML401);
        }
    }
}

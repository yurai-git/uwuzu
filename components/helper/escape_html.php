<?php

namespace Uwuzu\Components\Helper;

trait EscapeHtml
{
    public static function EscapeHtml(?string $argument): ?string
    {
        if (is_null($argument)) {
            return null;
        } else {
            return htmlspecialchars($argument, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML401);
        }
    }
}

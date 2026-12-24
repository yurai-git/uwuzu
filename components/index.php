<?php

declare(strict_types=1);

namespace Uwuzu;

// Autoload classes under the `Uwuzu\Components` namespace
spl_autoload_register(
    function (string $class): void {
        $prefix = 'Uwuzu\\Components\\';

        if (str_starts_with($class, $prefix)) {
            $parts = explode('\\', substr($class, strlen($prefix)));
            $toSnakeCase = fn (string $s) => strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $s));
            $dir = $toSnakeCase($parts[0]);
            $filePath = match (true) {
                // For `Button` → `button/index.php`
                (count($parts) === 1) => __DIR__ . "/{$dir}/index.php",
                // For `Helper\FilterAttributes` → `helper/filter_attributes.php`
                (count($parts) === 2 && $parts[0] === 'Helper') => __DIR__ . "/{$dir}/{$toSnakeCase($parts[1])}.php",
                // For `Button\Color` → `button/enumerations.php`
                (count($parts) === 2 && $parts[0] !== 'Helper') => __DIR__ . "/{$dir}/enumerations.php",
                default => null,
            };

            if (!is_null($filePath) && file_exists($filePath)) {
                require_once $filePath;
            }
        }
    }
);

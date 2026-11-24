<?php

namespace Uwuzu;

spl_autoload_register(function (string $class): void {
    $prefix = 'Uwuzu\\Components\\';
    if (str_starts_with($class, $prefix)) {
        $parts = explode('\\', substr($class, strlen($prefix)));
        $toSnake = fn (string $s) => strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $s));

        if (count($parts) === 1) {
            $file = __DIR__ . '/' . $toSnake($parts[0]) . '/index.php';
        } elseif (count($parts) === 2 && $parts[0] !== 'Helper') {
            $file = __DIR__ . '/' . $toSnake($parts[0]) . '/enumerations.php';
        } elseif ($parts[0] === 'Helper' && isset($parts[2])) {
            $file = __DIR__ . '/helper/' . $toSnake($parts[2]) . '.php';
        } else {
            return;
        }

        if (file_exists($file)) {
            require_once $file;
        }
    }
});

<?php

declare(strict_types=1);

namespace Uwuzu\Components;

use Uwuzu\Components\Helper;

class AppWrapper
{
    private static array $stack = [];

    public static function end(): void
    {
        echo self::getEnd();
    }

    public static function start(
        bool $bypassMinification = false,
        array $links = [],
        array $metas = [],
        array $scripts = [],
        ?string $title = null,
    ): void {
        $linksDefault = [
            [
                'rel' => 'apple-touch-icon',
                'href' => '/favicon/apple-touch-icon-180x180.png',
                'type' => 'image/png',
            ],
            [
                'rel' => 'icon',
                'href' => '/favicon/icon-192x192.png',
                'type' => 'image/png',
            ],
            [
                'rel' => 'manifest',
                'href' => '/manifest/manifest.json',
            ],
        ];
        $metasDefault = [
            [
                'charset' => 'utf-8',
            ],
            [
                'name' => 'viewport',
                'content' => 'width=device-width,initial-scale=1',
            ],
        ];

        $result = [
            'links' => array_merge($linksDefault, $links),
            'metas' => array_merge($metasDefault, $metas),
            'scripts' => $scripts,
            'title' => $title,
        ];
        self::$stack[] = $result;

        ob_start();
    }

    public static function getEnd(): string
    {
        $content = Helper::MinifyHtml(string: ob_get_clean());
        $stack = array_pop(self::$stack);

        $serverSettingsIni = $_SERVER['DOCUMENT_ROOT'] . '/server/serversettings.ini';
        $serverSettings = file_exists($serverSettingsIni) ? parse_ini_file($serverSettingsIni, true) : [];
        $serverName = $serverSettings['serverinfo']['server_name'] ?? 'ゆずさば';

        $links = [];
        $metas = [];
        $scripts = [];

        foreach ($stack['links'] as $link) {
            $attributes = Helper::FilterAttributes($link);
            $links[] = "<link {$attributes}>";
        }
        foreach ($stack['metas'] as $meta) {
            $attributes = Helper::FilterAttributes($meta);
            $metas[] = "<meta {$attributes}>";
        }
        foreach ($stack['scripts'] as $script) {
            $attributes = Helper::FilterAttributes($script);
            $scripts[] = "<script {$attributes}></script>";
        }

        $lang = Helper::EscapeHtml(string: 'ja-jp');
        $dir = Helper::EscapeHtml(string: 'ltr');
        $title = $stack['title'] ? "{$stack['title']} - {$serverName}" : $serverName;
        $minifiedLinks = implode('', $links);
        $minifiedMetas = implode('', $metas);
        $minifiedScripts = implode('', $scripts);

        $result = implode('', [
            '<!doctype html>',
            "<html lang='{$lang}' dir='{$dir}'>",
            '<head>',
            $minifiedMetas,
            "<title>{$title}</title>",
            $minifiedLinks,
            $minifiedScripts,
            '</head>',
            '<body>',
            $content,
            '</body>',
            '</html>',
        ]);

        error_log('HEAD=' . json_encode(substr($result, 0, 32)));
        return $result;
    }
}

<?php

namespace App\Support;

final class ToolSlugs
{
    public const SLUG_TO_VIEW = [
        // ...
        'hai-loc-phap-cu' => 'tools.hai-loc-phap-cu',
    ];

    /** @return list<string> */
    public static function all(): array
    {
        return array_keys(self::SLUG_TO_VIEW);
    }

    public static function isValid(string $slug): bool
    {
        return isset(self::SLUG_TO_VIEW[$slug]);
    }
}

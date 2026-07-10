<?php

declare(strict_types=1);

namespace KGV24\Library;

defined('_JEXEC') or die;

final class ApiConfig
{
    public const PRODUCTION_BASE_URL = 'https://kleingartenverein24.de';

    public static function baseUrl(): string
    {
        $override = trim((string) getenv('KGV24_API_BASE_URL'));

        if ($override !== '' && filter_var($override, FILTER_VALIDATE_URL) !== false) {
            return rtrim($override, '/');
        }

        return self::PRODUCTION_BASE_URL;
    }
}

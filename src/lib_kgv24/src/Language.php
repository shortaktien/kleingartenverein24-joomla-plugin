<?php

declare(strict_types=1);

namespace KGV24\Library;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;

final class Language
{
    private static bool $loaded = false;

    public static function load(): void
    {
        if (self::$loaded) {
            return;
        }

        Factory::getApplication()->getLanguage()->load('lib_kgv24', JPATH_LIBRARIES . '/kgv24');
        self::$loaded = true;
    }
}

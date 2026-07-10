<?php

defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use KGV24\Plugin\Content\Kgv24\Extension\Kgv24;

return new class implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            static function (Container $container): Kgv24 {
                $plugin = new Kgv24((array) PluginHelper::getPlugin('content', 'kgv24'));
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};

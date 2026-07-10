<?php

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ModuleHelper;
use KGV24\Library\ApiConfig;
use KGV24\Library\ApiClient;
use KGV24\Library\Renderer;

$type = (string) $params->get('content_type', 'vacant-plots');
$limit = max(0, (int) $params->get('limit', 0));
$componentParams = ComponentHelper::getParams('com_kgv24');
$client = new ApiClient(
    ApiConfig::baseUrl(),
    (string) $componentParams->get('api_token', ''),
    max(0, (int) $componentParams->get('cache_minutes', 10))
);

try {
    $output = Renderer::render($type, $client->getItems($type), $limit, (string) $componentParams->get('inquiry_email', ''));
} catch (\Throwable $exception) {
    $output = Renderer::notice($exception->getMessage());
}

$assets = Factory::getApplication()->getDocument()->getWebAssetManager();

if (!$assets->assetExists('style', 'lib_kgv24.site')) {
    $assets->registerStyle('lib_kgv24.site', 'media/lib_kgv24/css/site.css', [], ['version' => '1.0.0']);
}

$assets->useStyle('lib_kgv24.site');

require ModuleHelper::getLayoutPath('mod_kgv24', $params->get('layout', 'default'));

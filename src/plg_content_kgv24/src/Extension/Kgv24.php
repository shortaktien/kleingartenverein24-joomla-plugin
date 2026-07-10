<?php

declare(strict_types=1);

namespace KGV24\Plugin\Content\Kgv24\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;
use KGV24\Library\ApiConfig;
use KGV24\Library\ApiClient;
use KGV24\Library\Renderer;

final class Kgv24 extends CMSPlugin implements SubscriberInterface
{
    private const TAGS = [
        'kgv-garten' => 'vacant-plots',
        'kgv-arbeitseinsaetze' => 'work-assignments',
        'kgv-versammlungen' => 'meetings',
    ];

    public static function getSubscribedEvents(): array
    {
        return ['onContentPrepare' => 'prepareContent'];
    }

    public function prepareContent(ContentPrepareEvent $event): void
    {
        if (!$this->getApplication()->isClient('site')) {
            return;
        }

        $item = $event->getItem();

        if (!is_object($item) || !isset($item->text) || !is_string($item->text) || !str_contains($item->text, '{kgv-')) {
            return;
        }

        $params = ComponentHelper::getParams('com_kgv24');
        $client = new ApiClient(
            ApiConfig::baseUrl(),
            (string) $params->get('api_token', ''),
            max(0, (int) $params->get('cache_minutes', 10))
        );
        $loaded = [];

        foreach (self::TAGS as $tag => $type) {
            $pattern = '/\{' . preg_quote($tag, '/') . '(?:\s+limit\s*=\s*["\']?(\d+)["\']?)?\s*\}/i';
            $item->text = preg_replace_callback(
                $pattern,
                static function (array $matches) use ($client, $type, &$loaded, $params): string {
                    $limit = isset($matches[1]) ? max(0, (int) $matches[1]) : 0;

                    try {
                        $loaded[$type] ??= $client->getItems($type);

                        return Renderer::render($type, $loaded[$type], $limit, (string) $params->get('inquiry_email', ''));
                    } catch (\Throwable $exception) {
                        return Renderer::notice($exception->getMessage());
                    }
                },
                $item->text
            ) ?? $item->text;
        }

        $assets = $this->getApplication()->getDocument()->getWebAssetManager();

        if (!$assets->assetExists('style', 'lib_kgv24.site')) {
            $assets->registerStyle('lib_kgv24.site', 'media/lib_kgv24/css/site.css', [], ['version' => '1.0.0']);
        }

        $assets->useStyle('lib_kgv24.site');
    }
}

<?php

declare(strict_types=1);

namespace KGV24\Library;

defined('_JEXEC') or die;

use Joomla\CMS\Cache\CacheControllerFactoryInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Http\HttpFactory;
use Joomla\CMS\Language\Text;
use JsonException;
use RuntimeException;

final class ApiClient
{
    private const PATHS = [
        'vacant-plots' => '/api/tenant/wordpress/vacant-plots',
        'work-assignments' => '/api/tenant/wordpress/work-assignments',
        'meetings' => '/api/tenant/wordpress/meetings',
    ];

    public function __construct(
        private readonly string $baseUrl,
        private readonly string $token,
        private readonly int $cacheMinutes = 10
    ) {
    }

    public function testAuthentication(): array
    {
        return $this->request(self::PATHS['vacant-plots']);
    }

    public function getItems(string $type): array
    {
        if (!isset(self::PATHS[$type])) {
            throw new RuntimeException($this->text('LIB_KGV24_UNKNOWN_TYPE'));
        }

        if ($this->cacheMinutes <= 0) {
            return $this->extractItems($this->request(self::PATHS[$type]));
        }

        $factory = Factory::getContainer()->get(CacheControllerFactoryInterface::class);
        $cache = $factory->createCacheController('callback', [
            'caching' => true,
            'defaultgroup' => 'lib_kgv24',
            'lifetime' => $this->cacheMinutes,
        ]);
        $cacheId = hash('sha256', $type . '|' . $this->normalisedBaseUrl() . '|' . $this->token);

        return $cache->get(
            fn (): array => $this->extractItems($this->request(self::PATHS[$type])),
            [],
            $cacheId
        );
    }

    private function request(string $path): array
    {
        if (trim($this->token) === '') {
            throw new RuntimeException($this->text('LIB_KGV24_MISSING_TOKEN'));
        }

        $url = $this->normalisedBaseUrl() . '/' . ltrim($path, '/');

        try {
            $response = HttpFactory::getHttp()->get($url, [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . trim($this->token),
            ], 15);
        } catch (\Throwable $exception) {
            throw new RuntimeException($this->text('LIB_KGV24_API_UNAVAILABLE'), 0, $exception);
        }

        $data = [];

        if (trim((string) $response->body) !== '') {
            try {
                $decoded = json_decode((string) $response->body, true, 512, JSON_THROW_ON_ERROR);
                $data = is_array($decoded) ? $decoded : [];
            } catch (JsonException $exception) {
                throw new RuntimeException($this->text('LIB_KGV24_API_INVALID_JSON'), 0, $exception);
            }
        }

        if ($response->code < 200 || $response->code >= 300) {
            $message = $this->extractErrorMessage($data);

            if ($message === '' && in_array($response->code, [401, 403], true)) {
                $message = $this->text('LIB_KGV24_API_FORBIDDEN');
            }

            Language::load();
            throw new RuntimeException($message !== '' ? $message : Text::sprintf('LIB_KGV24_API_HTTP_ERROR', $response->code));
        }

        return $data;
    }

    private function normalisedBaseUrl(): string
    {
        $baseUrl = rtrim(trim($this->baseUrl), '/');

        return $baseUrl !== '' ? $baseUrl : 'https://kleingartenverein24.de';
    }

    private function extractItems(array $data): array
    {
        foreach (['items', 'hydra:member', 'member', 'data', 'results'] as $key) {
            if (isset($data[$key]) && is_array($data[$key])) {
                return array_values(array_filter($data[$key], 'is_array'));
            }
        }

        if ($data === [] || array_keys($data) === range(0, count($data) - 1)) {
            return array_values(array_filter($data, 'is_array'));
        }

        return [];
    }

    private function extractErrorMessage(array $data): string
    {
        foreach (['detail', 'message', 'error', 'title', 'hydra:description'] as $key) {
            if (isset($data[$key]) && is_string($data[$key]) && trim($data[$key]) !== '') {
                return trim($data[$key]);
            }
        }

        return '';
    }

    private function text(string $key): string
    {
        Language::load();

        return Text::_($key);
    }
}

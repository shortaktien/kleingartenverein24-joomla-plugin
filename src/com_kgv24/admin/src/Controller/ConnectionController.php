<?php

declare(strict_types=1);

namespace KGV24\Component\Kgv24\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;
use KGV24\Library\ApiClient;

final class ConnectionController extends BaseController
{
    public function test(): void
    {
        Session::checkToken() or jexit(Text::_('JINVALID_TOKEN'));

        if (!$this->app->getIdentity()->authorise('core.manage', 'com_kgv24')) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }

        $params = ComponentHelper::getParams('com_kgv24');
        $client = new ApiClient(
            (string) $params->get('api_base_url', 'https://kleingartenverein24.de'),
            (string) $params->get('api_token', ''),
            0
        );

        try {
            $result = $client->testAuthentication();
            $slug = $this->tenantSlug($result);
            $message = $slug !== ''
                ? Text::sprintf('COM_KGV24_AUTH_SUCCESS_TENANT', $slug)
                : Text::_('COM_KGV24_AUTH_SUCCESS');
            $this->app->enqueueMessage($message, 'success');
        } catch (\Throwable $exception) {
            $this->app->enqueueMessage($exception->getMessage(), 'error');
        }

        $this->setRedirect(Route::_('index.php?option=com_kgv24', false));
    }

    private function tenantSlug(array $result): string
    {
        foreach (['tenant_slug', 'tenantSlug', 'slug'] as $key) {
            if (isset($result[$key]) && is_scalar($result[$key])) {
                return trim((string) $result[$key]);
            }
        }

        if (isset($result['tenant']) && is_array($result['tenant'])) {
            foreach (['slug', 'tenant_slug', 'tenantSlug'] as $key) {
                if (isset($result['tenant'][$key]) && is_scalar($result['tenant'][$key])) {
                    return trim((string) $result['tenant'][$key]);
                }
            }
        }

        return '';
    }
}

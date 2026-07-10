<?php

declare(strict_types=1);

namespace KGV24\Component\Kgv24\Administrator\View\Kgv24;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\Registry\Registry;
use KGV24\Library\ApiConfig;
use KGV24\Library\ApiClient;

final class HtmlView extends BaseHtmlView
{
    public Registry $params;

    public string $apiStatus = 'missing';

    public string $apiMessage = '';

    public string $apiCheckedAt = '';

    public string $version = '1.0.0';

    public function display($tpl = null): void
    {
        $this->params = ComponentHelper::getParams('com_kgv24');
        $this->checkApiHealth();
        $assets = Factory::getApplication()->getDocument()->getWebAssetManager();

        if (!$assets->assetExists('style', 'com_kgv24.admin')) {
            $assets->registerStyle('com_kgv24.admin', 'media/com_kgv24/css/admin.css', [], ['version' => $this->version]);
        }

        $assets->useStyle('com_kgv24.admin');
        ToolbarHelper::title(Text::_('COM_KGV24'), 'link');
        ToolbarHelper::preferences('com_kgv24');
        parent::display($tpl);
    }

    private function checkApiHealth(): void
    {
        $token = trim((string) $this->params->get('api_token', ''));

        if ($token === '') {
            $this->apiMessage = Text::_('COM_KGV24_HEALTH_MISSING');

            return;
        }

        $this->apiCheckedAt = Factory::getDate('now')->format('Y-m-d H:i:s');
        $client = new ApiClient(
            ApiConfig::baseUrl(),
            $token,
            0
        );

        try {
            $client->testAuthentication();
            $this->apiStatus = 'success';
            $this->apiMessage = Text::_('COM_KGV24_HEALTH_SUCCESS');
        } catch (\Throwable $exception) {
            $this->apiStatus = 'error';
            $this->apiMessage = $exception->getMessage();
        }
    }
}

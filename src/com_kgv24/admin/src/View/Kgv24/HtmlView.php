<?php

declare(strict_types=1);

namespace KGV24\Component\Kgv24\Administrator\View\Kgv24;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\Registry\Registry;

final class HtmlView extends BaseHtmlView
{
    public Registry $params;

    public function display($tpl = null): void
    {
        $this->params = ComponentHelper::getParams('com_kgv24');
        ToolbarHelper::title(Text::_('COM_KGV24'), 'link');
        ToolbarHelper::preferences('com_kgv24');
        parent::display($tpl);
    }
}

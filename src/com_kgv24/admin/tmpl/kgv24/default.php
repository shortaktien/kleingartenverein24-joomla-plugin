<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$hasToken = trim((string) $this->params->get('api_token', '')) !== '';
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title"><?php echo Text::_('COM_KGV24_CONNECTION'); ?></h2>
                    <p><?php echo Text::_('COM_KGV24_CONNECTION_DESC'); ?></p>
                    <dl class="row">
                        <dt class="col-sm-3"><?php echo Text::_('COM_KGV24_API_URL'); ?></dt>
                        <dd class="col-sm-9"><code><?php echo htmlspecialchars((string) $this->params->get('api_base_url', 'https://kleingartenverein24.de'), ENT_QUOTES, 'UTF-8'); ?></code></dd>
                        <dt class="col-sm-3"><?php echo Text::_('COM_KGV24_API_KEY'); ?></dt>
                        <dd class="col-sm-9"><?php echo $hasToken ? Text::_('COM_KGV24_API_KEY_SAVED') : Text::_('COM_KGV24_API_KEY_MISSING'); ?></dd>
                    </dl>
                    <p>
                        <a class="btn btn-primary" href="<?php echo Route::_('index.php?option=com_config&view=component&component=com_kgv24'); ?>">
                            <?php echo Text::_('COM_KGV24_OPEN_SETTINGS'); ?>
                        </a>
                    </p>
                    <form action="<?php echo Route::_('index.php?option=com_kgv24&task=connection.test'); ?>" method="post">
                        <button class="btn btn-outline-secondary" type="submit"<?php echo $hasToken ? '' : ' disabled'; ?>>
                            <?php echo Text::_('COM_KGV24_TEST_CONNECTION'); ?>
                        </button>
                        <?php echo HTMLHelper::_('form.token'); ?>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title h4"><?php echo Text::_('COM_KGV24_USAGE'); ?></h2>
                    <p><?php echo Text::_('COM_KGV24_USAGE_DESC'); ?></p>
                    <ul>
                        <li><code>{kgv-garten limit="6"}</code></li>
                        <li><code>{kgv-arbeitseinsaetze limit="3"}</code></li>
                        <li><code>{kgv-versammlungen limit="2"}</code></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

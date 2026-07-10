<?php

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use KGV24\Library\ApiConfig;

$hasToken = trim((string) $this->params->get('api_token', '')) !== '';
?>
<div class="container-fluid">
    <div class="kgv24-admin-grid">
        <main>
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="card-title"><?php echo Text::_('COM_KGV24_CONNECTION'); ?></h2>
                    <p><?php echo Text::_('COM_KGV24_CONNECTION_DESC'); ?></p>
                    <dl class="row">
                        <dt class="col-sm-3"><?php echo Text::_('COM_KGV24_API_URL'); ?></dt>
                        <dd class="col-sm-9"><code><?php echo htmlspecialchars(ApiConfig::baseUrl(), ENT_QUOTES, 'UTF-8'); ?></code></dd>
                        <dt class="col-sm-3"><?php echo Text::_('COM_KGV24_API_KEY'); ?></dt>
                        <dd class="col-sm-9"><?php echo $hasToken ? Text::_('COM_KGV24_API_KEY_SAVED') : Text::_('COM_KGV24_API_KEY_MISSING'); ?></dd>
                    </dl>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-primary" href="<?php echo Route::_('index.php?option=com_config&view=component&component=com_kgv24'); ?>">
                            <?php echo Text::_('COM_KGV24_OPEN_SETTINGS'); ?>
                        </a>
                        <form action="<?php echo Route::_('index.php?option=com_kgv24&task=connection.test'); ?>" method="post">
                            <button class="btn btn-outline-secondary" type="submit"<?php echo $hasToken ? '' : ' disabled'; ?>>
                                <?php echo Text::_('COM_KGV24_TEST_CONNECTION'); ?>
                            </button>
                            <?php echo HTMLHelper::_('form.token'); ?>
                        </form>
                    </div>
                </div>
            </div>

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
        </main>

        <aside class="kgv24-admin-sidebar" aria-label="<?php echo Text::_('COM_KGV24_INFO'); ?>">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title h4"><?php echo Text::_('COM_KGV24_API_HEALTH'); ?></h2>
                    <p class="kgv24-health kgv24-health--<?php echo htmlspecialchars($this->apiStatus, ENT_QUOTES, 'UTF-8'); ?>">
                        <span class="kgv24-health__dot" aria-hidden="true"></span>
                        <span><?php echo htmlspecialchars($this->apiMessage, ENT_QUOTES, 'UTF-8'); ?></span>
                    </p>
                    <?php if ($this->apiCheckedAt !== '') : ?>
                        <p class="text-muted small mb-0"><?php echo Text::sprintf('COM_KGV24_HEALTH_CHECKED', htmlspecialchars($this->apiCheckedAt, ENT_QUOTES, 'UTF-8')); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="card-title h4"><?php echo Text::_('COM_KGV24_INFO'); ?></h2>
                    <p class="mb-2"><strong><?php echo Text::_('COM_KGV24_SUPPORT'); ?></strong><br><a href="mailto:hallo@shortaktien.de">hallo@shortaktien.de</a></p>
                    <p class="mb-2"><strong><?php echo Text::_('COM_KGV24_VERSION'); ?></strong><br><?php echo htmlspecialchars($this->version, ENT_QUOTES, 'UTF-8'); ?></p>
                    <div class="kgv24-links">
                        <a href="https://kleingartenverein24.de/" target="_blank" rel="noopener noreferrer"><?php echo Text::_('COM_KGV24_PRODUCT_WEBSITE'); ?></a>
                        <a href="https://shortaktien.de/" target="_blank" rel="noopener noreferrer"><?php echo Text::_('COM_KGV24_COMPANY_WEBSITE'); ?></a>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>

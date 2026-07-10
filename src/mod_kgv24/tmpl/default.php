<?php

defined('_JEXEC') or die;
?>
<div class="kgv24-module<?php echo htmlspecialchars((string) $params->get('moduleclass_sfx', ''), ENT_QUOTES, 'UTF-8'); ?>">
    <?php echo $output; // phpcs:ignore Joomla.Security.EscapeOutput.OutputNotEscaped -- Escaped by the shared renderer. ?>
</div>

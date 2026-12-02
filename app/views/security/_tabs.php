<?php
$r = current_route();
$tabs = SecurityController::TABS;
if (can('audit.view')) {
    $tabs['audit'] = 'Audit log';
}
?>
<nav class="seg admin-tabs" data-pagenav aria-label="Roles and security">
    <?php foreach ($tabs as $route => $label): ?>
        <a href="<?= e(url($route)) ?>"<?= $r === $route || ($route === 'security' && $r === 'security/role') ? ' class="active"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>

<?php
$r = current_route();
$tabs = [
    'setup'                 => 'School details',
    'setup/years'           => 'Years & terms',
    'setup/classes'         => 'Classes',
    'setup/subjects'        => 'Class subjects',
    'setup/modules'         => 'Modules on/off',
    'setup/columns'         => 'List columns',
    'setup/app'             => 'Phone app',
    'setup/privacy'         => 'Data protection',
    'setup/privacy/requests'=> 'Data requests',
];
?>
<nav class="seg admin-tabs" data-pagenav aria-label="School setup">
    <?php foreach ($tabs as $route => $label): ?>
        <a href="<?= e(url($route)) ?>"<?= $r === $route ? ' class="active"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>

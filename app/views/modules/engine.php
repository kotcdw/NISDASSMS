<?php /** NISDAS APPS: the launcher, grouped into sections by module. $groups = sectionLabel => [key => [label, href, icon]]. */ ?>
<div class="eng-board">
    <h1 class="sr-only">NISDAS APPS</h1>
    <div class="eng-board-inner">
        <?php foreach ($groups as $gLabel => $cells): ?>
        <section class="eng-group">
            <h2 class="eng-group-title"><?= e($gLabel) ?></h2>
            <div class="eng-board-grid">
                <?php foreach ($cells as $k => [$label, $href, $icon]): ?>
                <a class="eng-cell" href="<?= e($href) ?>" data-engine="<?= e($k) ?>">
                    <span class="eng-cell-ico"><?= Engine::icon($icon, 72) ?></span>
                    <span class="eng-cell-label"><?= e($label) ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endforeach; ?>
    </div>
</div>

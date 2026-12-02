<?php $cur = current_route(); ?>
<div class="page-head">
    <div><h1>Finance</h1></div>
    <?php require __DIR__ . '/_actions.php'; ?>
</div>
<?php if ($pendingPay && can('requisitions.pay')): ?><div class="alert alert-info"><?= $pendingPay ?> approved requisition(s) waiting to be paid. <a href="<?= e(url('requisitions', ['tab' => 'pay'])) ?>">Open them</a>.</div><?php endif; ?>

<?php $menu = FinanceMenu::visible(); ?>
<div class="fin-dir">
    <?php foreach ($menu as $group => $cols): ?>
    <section class="fin-dir-group">
        <h2 class="fin-dir-head"><?= e($group) ?></h2>
        <div class="fin-dir-items">
        <?php foreach ($cols as $items): foreach ($items as $it): $route = $it[0]; if ($route === $cur) continue; ?>
            <a class="fin-dir-item" href="<?= e(url($route)) ?>">
                <span class="fin-dir-label"><?= e($it[1]) ?></span>
                <span class="fin-dir-desc"><?= e($it[2]) ?></span>
            </a>
        <?php endforeach; endforeach; ?>
        </div>
    </section>
    <?php endforeach; ?>
</div>

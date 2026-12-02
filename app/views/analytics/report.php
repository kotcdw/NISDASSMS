<?php /* In-app analytics report: tab nav + report body + print/export. Expects $tab, $term, $d. */ $tabs = AnalyticsController::TABS; ?>
<div class="page-head">
    <div><h1><?= e($tabs[$tab][0]) ?></h1></div>
    <div class="actions">
        <a class="btn btn-ghost" href="<?= e(url('analytics', array_filter(['tab' => $tab, 'term' => $term['id'] ?? null, 'print' => 1]))) ?>" target="_blank" rel="noopener">Print / PDF</a>
        <a class="btn btn-ghost" href="<?= e(url('analytics', array_filter(['tab' => $tab, 'term' => $term['id'] ?? null, 'export' => 1]))) ?>">Export (CSV)</a>
    </div>
</div>
<nav class="seg" data-pagenav>
    <?php foreach ($tabs as $k => [$label, $perm]): if (!can($perm)) continue; ?>
    <a href="<?= e(url('analytics', ['tab' => $k])) ?>"<?= $k === $tab ? ' class="active"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>
<div class="card an-report">
    <div class="print-tables"><?php require __DIR__ . '/_body.php'; ?></div>
</div>

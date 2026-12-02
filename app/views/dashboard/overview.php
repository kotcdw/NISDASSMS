<?php
/* Rebuilt dashboard: accurate KPI tiles + charts, grouped by area. Expects $kpis, $charts, $terms, $term, $asOf. */
$areas = Widgets::AREAS;
$trendMarkup = function ($trend) {
    if (!is_array($trend) || count($trend) < 2) return '';
    $dir = (string) ($trend[0] ?? '');
    $text = (string) ($trend[1] ?? '');
    $upIsGood = (bool) ($trend[2] ?? true);
    $good = ($dir === 'up') === $upIsGood;
    $cls = ($dir === 'up' || $dir === 'down') ? ($good ? 'good' : 'bad') : 'flat';
    $arrow = $dir === 'up' ? '&#9650;' : ($dir === 'down' ? '&#9660;' : '');
    return '<span class="dk-trend ' . $cls . '">' . $arrow . ' ' . e($text) . '</span>';
};
?>
<div class="dash">
    <header class="dash-head">
        <div><h1>Dashboard</h1></div>
        <div class="dash-tools">
            <?php if ($terms): ?>
            <form method="get" action="<?= e(url('dashboard')) ?>" class="dash-term">
                <label class="sr-only" for="d-term">Term</label>
                <select id="d-term" name="term" data-autosubmit><?php foreach ($terms as $t): ?><option value="<?= (int) $t['id'] ?>"<?= selected($term['id'] ?? 0, $t['id']) ?>><?= e($t['year_name'] . ' · ' . $t['name']) ?></option><?php endforeach; ?></select>
            </form>
            <?php endif; ?>
            <button type="button" class="btn btn-sm" data-print>Print</button>
        </div>
    </header>

    <?php if ($kpis): ?>
    <div class="dash-kpis">
        <?php foreach ($kpis as $key => $k): $href = $k['href'] ?? null; ?>
        <?php if ($href): ?><a class="dash-kpi" data-area="<?= e($k['area']) ?>" href="<?= e(url($href)) ?>">
        <?php else: ?><div class="dash-kpi" data-area="<?= e($k['area']) ?>">
        <?php endif; ?>
            <span class="dk-label"><?= e($k['title']) ?></span>
            <strong class="dk-val"><?= e((string) ($k['value'] ?? '—')) ?></strong>
            <?php if (!empty($k['sub'])): ?><span class="dk-sub"><?= e($k['sub']) ?></span><?php endif; ?>
            <?= $trendMarkup($k['trend'] ?? null) ?>
        <?php if ($href): ?></a><?php else: ?></div><?php endif; ?>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php foreach ($areas as $areaKey => $areaLabel):
        $areaCharts = array_filter($charts, fn($c) => $c['area'] === $areaKey);
        if (!$areaCharts) continue; ?>
    <section class="dash-section">
        <h2 class="dash-section-head"><?= e($areaLabel) ?></h2>
        <div class="dash-charts">
            <?php foreach ($areaCharts as $key => $c): ?>
            <div class="dash-chart<?= !empty($c['wide']) ? ' is-wide' : '' ?>">
                <div class="dash-chart-head">
                    <h3><?= e($c['title']) ?></h3>
                    <?php if (!empty($c['href'])): ?><a class="dash-chart-link" href="<?= e(url($c['href'])) ?>">Open &rarr;</a><?php endif; ?>
                </div>
                <div class="dash-chart-body">
                    <?php if (!empty($c['empty'])): ?><p class="muted dash-chart-empty"><?= e($c['empty']) ?></p>
                    <?php elseif (!empty($c['chart'])): ?><?= $c['chart'] ?>
                    <?php else: ?><p class="muted dash-chart-empty">Nothing to show yet.</p><?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endforeach; ?>

    <?php if (!$kpis && !$charts): ?>
    <div class="card"><p class="muted">No dashboard figures for your role yet.</p></div>
    <?php endif; ?>

    <p class="dash-foot muted">Figures are worked out from the school's own records &middot; updated <?= e($asOf) ?>.</p>
</div>

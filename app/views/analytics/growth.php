<?php /* School growth: multi-year trend KPIs + panels. Expects $kpis, $panels, $terms, $term. */ ?>
<div class="page-head">
    <div><h1>School growth</h1></div>
    <div class="actions">
        <?php if ($terms): ?>
        <form method="get" action="<?= e(url('analytics/growth')) ?>" class="list-pick" data-autosubmit>
            <label class="sr-only" for="g-term">Year</label>
            <select id="g-term" name="term"><?php foreach ($terms as $t): ?><option value="<?= (int) $t['id'] ?>"<?= selected($term['id'] ?? 0, $t['id']) ?>><?= e($t['year_name'] . ' · ' . $t['name']) ?></option><?php endforeach; ?></select>
        </form>
        <?php endif; ?>
        <a class="btn btn-ghost" href="<?= e(url('analytics')) ?>">All reports</a>
    </div>
</div>
<p class="muted" style="margin:0 0 1.2rem">Each academic year compared with the years before it &mdash; up to five.</p>
<?php if ($kpis): ?><div class="an-kpis an-kpis-5"><?= implode('', $kpis) ?></div><?php endif; ?>
<?php if ($panels): ?><div class="an-ggrid"><?= implode('', $panels) ?></div><?php endif; ?>
<?php if (!$kpis && !$panels): ?><div class="card"><p class="muted">No growth figures to show yet.</p></div><?php endif; ?>

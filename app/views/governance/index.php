<?php $gt = 'governance'; $pct = fn($v) => $v === null ? '—' : rtrim(rtrim(number_format((float) $v, 1), '0'), '.') . '%'; ?>
<div class="page-head"><div><h1>Governance &amp; risk</h1></div>
    <?php if (can('governance.manage')): ?><div class="actions"><a class="btn btn-primary" href="<?= e(url('governance/risks/new')) ?>">+ Record a risk</a></div><?php endif; ?></div>
<?php require __DIR__ . '/_tabs.php'; ?>
<div class="card" style="padding:0"><h2 style="padding:1rem 1.2rem 0">Top open risks</h2><div class="table-wrap"><table>
    <tr><th>Ref</th><th>Risk</th><th>Score</th><th>Mitigation</th><th>Review</th></tr>
    <?php foreach ($risks as $r): $sc = $r['likelihood'] * $r['impact']; [$lv, $lt] = Governance::level($sc); [$ml, $mt] = Governance::MITIGATION[$r['mitigation_status']]; ?>
    <tr><td><a href="<?= e(url('governance/risks/' . $r['id'])) ?>"><?= e($r['ref_no']) ?></a></td><td><?= e($r['title']) ?></td><td><?= badge($sc . ' ' . $lv, $lt) ?></td><td><?= badge($ml, $mt) ?></td><td><?= $r['review_date'] ? e(fmt_date($r['review_date'])) : '—' ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$risks): ?><tr><td colspan="5" class="muted">No open risks recorded.</td></tr><?php endif; ?>
</table></div></div>

<?php
$goOpen = old('destination') !== '';
$when = fn(array $r) => $r['out_at'] ?: ($r['requested_at'] ?? $r['out_at']);
?>
<?php if ($all && !empty($pending)): ?>
<div class="card" style="border-color:#f1c21b">
    <h2 style="margin-top:0">Movement requests to approve <?= badge((string) count($pending), 'warn') ?></h2>
    <?php foreach ($pending as $m): ?>
    <div style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;padding:.55rem 0;border-top:1px solid #eef1f6">
        <div style="flex:1 1 240px">
            <strong><?= e($m['name']) ?></strong> → <?= e($m['destination']) ?>
            <span class="muted">(<?= e(Registers::MOVE_PURPOSES[$m['purpose']] ?? '') ?><?= $m['expected_back'] ? ', back by ' . e(substr($m['expected_back'], 11, 5)) : '' ?>)</span>
            <?php if ($m['details']): ?><br><small class="muted"><?= e($m['details']) ?></small><?php endif; ?>
            <br><small class="muted">Requested <?= e(date('D j M H:i', strtotime((string) $when($m)))) ?></small>
        </div>
        <form method="post" action="<?= e(url('movements/' . $m['id'] . '/approve')) ?>" class="inline"><?= csrf_field() ?><button class="btn btn-sm btn-good" type="submit">Approve</button></form>
        <form method="post" action="<?= e(url('movements/' . $m['id'] . '/decline')) ?>" class="inline" style="display:flex;gap:.3rem;align-items:center">
            <?= csrf_field() ?><input name="note" maxlength="255" placeholder="Reason (optional)" style="max-width:160px;min-width:0"><button class="btn btn-sm btn-danger" type="submit">Decline</button>
        </form>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php if ($all && $outNow): ?>
<div class="card"><h2 style="margin-top:0">Out of school now</h2>
    <?php foreach ($outNow as $m): $late = $m['expected_back'] && $m['expected_back'] < date('Y-m-d H:i:s'); ?>
    <p style="margin:0 0 .4rem"><strong><?= e($m['name']) ?></strong> — <?= e($m['destination']) ?> (<?= e(Registers::MOVE_PURPOSES[$m['purpose']] ?? '') ?>), left <?= e(substr((string) $m['out_at'], 11, 5)) ?><?= $m['expected_back'] ? ', back by ' . e(substr($m['expected_back'], 11, 5)) : '' ?> <?= $late ? badge('Late back', 'warn') : '' ?></p>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php if ($mine && $mine['status'] === 'pending'): ?>
<div class="alert alert-warning">Your request to go to <strong><?= e($mine['destination']) ?></strong> is waiting for the Head Teacher to approve. You can go out once it is approved.</div>
<?php elseif ($mine && $mine['status'] === 'approved'): ?>
<div class="alert alert-info">You are out: left at <?= e(substr((string) $mine['out_at'], 11, 5)) ?> for <?= e($mine['destination']) ?>.</div>
<?php endif; ?>
<div class="xgrid-box" data-xgrid="movements" data-xgrid-file="staff-movements-<?= e($period === 'custom' ? $from . '-to-' . $to : $period) ?>">
<div class="page-head">
    <div><h1>Staff movement book</h1></div>
    <div class="actions">
        <?= export_grid_menu() ?>
        <?php if ($mine && $mine['status'] === 'approved'): ?>
        <form method="post" action="<?= e(url('movements/' . $mine['id'] . '/back')) ?>" class="inline"><?= csrf_field() ?><button class="btn btn-primary" type="submit">I am back</button></form>
        <?php elseif ($mine && $mine['status'] === 'pending'): ?>
        <span class="btn btn-ghost" aria-disabled="true">Awaiting approval…</span>
        <?php else: ?>
        <button type="button" class="btn btn-primary" data-help="go-out" aria-expanded="<?= $goOpen ? 'true' : 'false' ?>">+ Request to go out</button>
        <?php endif; ?>
    </div>
</div>
<?php $route = 'movements'; require __DIR__ . '/_range.php'; ?>
<?php if (!$mine): ?>
<div id="go-out" class="card"<?= $goOpen ? '' : ' hidden' ?>>
    <h2>Request to go out</h2>
    <p class="muted" style="margin-top:0">The Head Teacher must approve this before you leave.</p>
    <form method="post" action="<?= e(url('movements')) ?>" class="form">
        <?= csrf_field() ?>
        <label class="required">Where to<input name="destination" maxlength="150" required value="<?= e(old('destination')) ?>" placeholder="e.g. District education office"></label>
        <div class="grid-2">
            <label class="required">Why<select name="purpose"><?php foreach (Registers::MOVE_PURPOSES as $k => $l): ?><option value="<?= e($k) ?>"<?= selected(old('purpose', 'official'), $k) ?>><?= e($l) ?></option><?php endforeach; ?></select></label>
            <label>Back by<input type="time" name="expected_back" value="<?= e(old('expected_back')) ?>"></label>
        </div>
        <label>Details<input name="details" maxlength="255" value="<?= e(old('details')) ?>"></label>
        <div class="gate-actions"><button class="btn btn-primary" type="submit">Send request to the Head</button><button type="button" class="btn btn-ghost" data-help="go-out">Cancel</button></div>
    </form>
</div>
<?php endif; ?>
<div class="xg-scroll"><table class="xgrid">
    <thead><tr><?= list_th(['date' => ['Date', 'date']] + ($all ? ['name' => ['Staff']] : []) + ['where' => ['Where to'], 'why' => ['Why'], 'details' => ['Details'], 'status' => ['Status'], 'out' => ['Out'], 'expected' => ['Expected back'], 'back' => ['Back']]) ?><th class="xg-act"></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): $w = (string) $when($r); $today = substr($w, 0, 10) === date('Y-m-d'); ?>
    <tr>
        <td data-c="date" data-s="<?= e($w) ?>" style="white-space:nowrap"><?= e(date('D j M', strtotime($w))) ?></td>
        <?php if ($all): ?><td data-c="name"><strong><?= e($r['name']) ?></strong></td><?php endif; ?>
        <td data-c="where"><?= e($r['destination']) ?></td>
        <td data-c="why"><?= e(Registers::MOVE_PURPOSES[$r['purpose']] ?? '') ?></td>
        <td data-c="details"><?= e((string) $r['details']) ?><?php if ($r['status'] === 'declined' && $r['decline_note']): ?><br><small class="muted">Declined: <?= e($r['decline_note']) ?></small><?php endif; ?></td>
        <td data-c="status" data-s="<?= e($r['status']) ?>"><?php
            if ($r['status'] === 'pending') { echo badge('Awaiting approval', 'warn'); }
            elseif ($r['status'] === 'declined') { echo badge('Declined', 'bad'); }
            elseif (!$r['back_at']) { echo badge('Out', 'info'); }
            else { echo badge('Returned', 'good'); }
        ?></td>
        <td data-c="out"><?= $r['out_at'] ? e(substr((string) $r['out_at'], 11, 5)) : '' ?></td>
        <td data-c="expected"><?= $r['expected_back'] ? e(substr($r['expected_back'], 11, 5)) : '' ?></td>
        <td data-c="back"><?php if ($r['back_at']): ?><?= e(substr($r['back_at'], 11, 5)) ?><?php elseif ($r['status'] === 'approved' && !$today): ?><span class="muted">not recorded</span><?php endif; ?></td>
        <td class="xg-act"><?php if ($r['status'] === 'approved' && !$r['back_at'] && $today): ?><form method="post" action="<?= e(url('movements/' . $r['id'] . '/back')) ?>"><?= csrf_field() ?><button class="btn btn-sm" type="submit">Back now</button></form><?php elseif ($all && $r['status'] === 'pending'): ?><form method="post" action="<?= e(url('movements/' . $r['id'] . '/approve')) ?>" class="inline"><?= csrf_field() ?><button class="btn btn-sm btn-good" type="submit">Approve</button></form><?php endif; ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p class="xg-empty muted"<?= $rows ? ' hidden' : '' ?> data-xg-empty>No movements in this period.</p>
</div>
</div>

<?php require __DIR__ . '/_tabs.php'; ?>
<div class="xgrid-box" data-xgrid="roles" data-xgrid-file="roles-and-security">
<div class="page-head">
    <div><h1>Roles &amp; security</h1></div>
    <div class="actions"><?= export_grid_menu() ?><a class="btn btn-primary" href="<?= e(url('security/role')) ?>">+ New role</a></div>
</div>
<div class="xg-scroll"><table class="xgrid">
    <thead><tr><?= list_th(['role' => ['Role'], 'people' => ['People', 'num', 'num'], 'perms' => ['Permissions', 'num', 'num'], 'records' => ['Student records'], 'twostep' => ['2-step sign-in']]) ?><th class="xg-act"></th></tr></thead>
    <tbody>
    <?php foreach ($roles as $k => $r): $c = $counts[$k] ?? ['active' => 0, 'total' => 0, 'mfa' => 0]; $n = $k === 'super_admin' ? count(Permissions::all()) : count($grants[$k] ?? []); ?>
    <tr<?= (int) $r['is_active'] ? '' : ' class="muted"' ?>>
        <td data-c="role">
            <strong><?= e($r['name']) ?></strong><?= (int) $r['is_system'] ? '' : ' ' . badge('Custom', 'info') ?><?= (int) $r['is_active'] ? '' : ' ' . badge('Off', 'bad') ?>
        </td>
        <td data-c="people" class="num"><?= (int) $c['active'] ?></td>
        <td data-c="perms" class="num" data-s="<?= $n ?>"><?= $k === 'super_admin' ? 'All' : $n ?></td>
        <td data-c="records"><?= $r['kind'] !== 'staff' ? 'Own children / self' : ($r['data_scope'] === 'own' ? badge('Own classes', 'info') : 'All classes') ?></td>
        <td data-c="twostep"><?= (int) $r['require_2fa'] ? badge('Required', 'good') : 'Optional' ?></td>
        <td class="xg-act"><a class="btn btn-sm" href="<?= e(url('security/role', ['key' => $k])) ?>"><?= $k === 'super_admin' ? 'View' : 'Edit' ?></a></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p class="xg-empty muted"<?= $roles ? ' hidden' : '' ?> data-xg-empty>No roles yet.</p>
</div>
</div>

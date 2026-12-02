<?php
$builtIn = count(array_filter($roles, static fn($r) => (int) ($r['is_system'] ?? 0) === 1));
$custom = count($roles) - $builtIn;
$sensitive = 0;
foreach (Permissions::CATALOG as $list) {
    foreach ($list as [, , $risk]) {
        if ($risk === 'high') {
            $sensitive++;
        }
    }
}
?>
<div class="page-head sec-head">
    <div>
        <div class="breadcrumb">Administration / Roles &amp; security</div>
        <h1>Permission matrix</h1>
    </div>
</div>
<?php require __DIR__ . '/_tabs.php'; ?>

<form method="post" action="<?= e(url('security/matrix')) ?>" data-confirm="Save the permission changes for all roles?">
    <?= csrf_field() ?>
    <div class="sec-filter">
        <label class="adm-search" for="sec-perm-q">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4 4"/></svg>
            <input type="search" id="sec-perm-q" data-perm-search="matrix" value="" placeholder="" aria-label="Find a permission">
        </label>
    </div>
    <?php $first = (string) (array_values(array_filter(array_keys($roles), fn($k) => $k !== 'super_admin'))[0] ?? array_key_first($roles)); ?>
    <div class="card ptabs sec-matrix" data-ptabs style="padding:0">
        <div class="ptab-bar" role="tablist" aria-label="Roles">
        <?php foreach ($roles as $k => $r): $sel = (string) $k === $first; ?>
            <button type="button" role="tab" id="pt-<?= e((string) $k) ?>" aria-controls="pp-<?= e((string) $k) ?>" aria-selected="<?= $sel ? 'true' : 'false' ?>"<?= $sel ? '' : ' tabindex="-1"' ?> data-ptab="<?= e((string) $k) ?>"<?= (int) $r['is_active'] ? '' : ' style="opacity:.6"' ?>><?= e($r['name']) ?> <span class="ptab-n"><?= $k === 'super_admin' ? 'All' : count($grants[$k] ?? []) ?></span></button>
        <?php endforeach; ?>
        </div>
        <?php foreach ($roles as $k => $r): ?>
        <div class="ptab-panel" role="tabpanel" id="pp-<?= e((string) $k) ?>" aria-labelledby="pt-<?= e((string) $k) ?>" data-ppanel="<?= e((string) $k) ?>"<?= (string) $k === $first ? '' : ' hidden' ?>>
            <div class="sec-role-head">
                <div><strong><?= e($r['name']) ?></strong><?= (int) $r['is_active'] ? '' : ' <span class="muted">(not in use)</span>' ?><?= $k === 'super_admin' ? ' <span class="muted">— always has every permission.</span>' : '' ?></div>
                <a class="btn btn-sm" href="<?= e(url('security/role', ['key' => $k])) ?>">Open the <?= e($r['name']) ?> role →</a>
            </div>
            <div class="table-wrap"><table class="matrix">
                <tbody>
                <?php foreach (Permissions::CATALOG as $module => $list): ?>
                    <tr class="sec-group"><th colspan="2" style="text-align:left"><?= e($module) ?></th></tr>
                    <?php foreach ($list as $p => [$label, $desc, $risk]): $lock = $k === 'super_admin' ? 'Super Admin always has every permission' : Permissions::lockReason($p, $r['kind'], (string) $k); $forced = $p === 'staff' && $r['kind'] === 'staff'; $on = $k === 'super_admin' || $forced || in_array($p, $grants[$k] ?? [], true); $cid = 'pm-' . $k . '-' . $p; ?>
                    <tr>
                        <td style="width:1%;text-align:center;padding-right:0"><input type="checkbox" id="<?= e($cid) ?>" <?= $k === 'super_admin' || $lock || $forced ? 'disabled' : 'name="perm[' . e($k) . '][]"' ?> value="<?= e($p) ?>"<?= checked($on && ($k === 'super_admin' || $forced || !$lock)) ?><?= $lock ? ' title="' . e($lock) . '"' : '' ?>></td>
                        <td><label for="<?= e($cid) ?>" style="margin:0;font-weight:400;cursor:pointer"><?= e($label) ?><?= $risk === 'high' ? ' <span class="sec-dot" title="Sensitive permission" aria-label="Sensitive permission">●</span>' : '' ?><?php if ($desc): ?> <small class="muted"><?= e($desc) ?></small><?php endif; ?><?php if ($lock && $k !== 'super_admin'): ?> <small class="muted">(<?= e($lock) ?>)</small><?php endif; ?></label></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
                </tbody>
            </table></div>
            <p class="sec-empty" hidden>No permissions match that search.</p>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="sec-save">
        <button class="btn btn-primary" type="submit">Save all changes</button>
        <span class="hint"><span class="sec-dot" aria-hidden="true">●</span> = sensitive permission. Approve + pay requisitions, and prepare + approve payroll, cannot be given to the same role.</span>
    </div>
</form>

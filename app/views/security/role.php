<?php
$isNew = !$role;
$key = $role['role_key'] ?? '';
$isSuper = $key === 'super_admin';
$kind = $role['kind'] ?? 'staff';
$v = fn($k, $d = '') => old($k, $role[$k] ?? $d);
$checkedPerms = old('perms', $perms);
$days = old('days', array_filter(explode(',', (string) ($role['allowed_days'] ?? ''))));
$permTotal = 0;
$permOn = 0;
foreach (Permissions::CATALOG as $list) {
    foreach ($list as $p => [, , $risk]) {
        $permTotal++;
        if ($isSuper || in_array($p, (array) $checkedPerms, true) || ($p === 'staff' && $kind === 'staff')) {
            $permOn++;
        }
    }
}
?>
<div class="page-head sec-head">
    <div>
        <div class="breadcrumb"><a href="<?= e(url('security')) ?>">Roles &amp; security</a> / <?= $isNew ? 'New role' : e($role['name']) ?></div>
        <h1><?= $isNew ? 'New role' : e($role['name']) ?></h1>
    </div>
    <?php if (!$isNew): ?>
        <div class="actions">
            <?= $isSuper ? badge('All permissions', 'info') : ((int) ($role['is_system'] ?? 0) ? badge('Built-in role', 'info') : badge('Custom role', 'good')) ?>
            <?php if ((int) ($role['is_system'] ?? 0) && !$isSuper): ?>
                <form method="post" action="<?= e(url('security/role/reset')) ?>" data-confirm="Put this role's permissions back to the recommended set?"><?= csrf_field() ?><input type="hidden" name="key" value="<?= e($key) ?>"><button class="btn" type="submit">Reset to recommended</button></form>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/_tabs.php'; ?>
<form method="post" action="<?= e(url('security/role')) ?>" class="form">
    <?= csrf_field() ?><input type="hidden" name="key" value="<?= e($key) ?>">
    <div class="cols">
        <div class="card">
            <h2>Role details</h2>
            <label class="required">Name <input name="name" required maxlength="80" value="<?= e($v('name')) ?>" placeholder="e.g. Deputy Head, Librarian, School Nurse"></label>
            <?php if ($isNew): ?>
            <label class="required">Works like (for teacher lists, class scope…)
                <select name="base_role" required><option value="">— choose —</option><?php foreach ($bases as $k => $n): ?><option value="<?= e($k) ?>"<?= selected($k, (string) old('base_role')) ?>><?= e($n) ?></option><?php endforeach; ?></select></label>
            <?php endif; ?>
            <?php if ($kind === 'staff' && !$isSuper): ?>
            <label>Student records this role can see
                <select name="data_scope"><option value="all">All classes</option><option value="own"<?= selected('own', (string) $v('data_scope', 'all')) ?>>Only classes they teach or are class teacher of</option></select></label>
            <?php endif; ?>
            <?php if (!$isSuper && !$isNew): ?><label style="font-weight:400"><input type="checkbox" name="is_active" value="1"<?= checked((int) $v('is_active', 1) === 1) ?>> Role switched on (off = nobody with this role can sign in)</label><?php elseif ($isNew): ?><input type="hidden" name="is_active" value="1"><?php endif; ?>
        </div>
        <div class="card">
            <h2>Sign-in rules</h2>
            <p class="muted">Extra checks for people with this role.</p>
            <label style="font-weight:400"><input type="checkbox" name="require_2fa" value="1"<?= checked($isSuper || (int) $v('require_2fa', 0) === 1) ?><?= $isSuper ? ' disabled' : '' ?>> Require 2-step sign-in (authenticator app)<?= $isSuper ? ' — always on for Super Admin' : '' ?></label>
            <label>Sign out automatically after (minutes without activity) <input type="number" name="idle_minutes" min="5" max="<?= $isSuper ? 30 : 480 ?>" required value="<?= (int) $v('idle_minutes', 30) ?>" style="max-width:120px"></label>
            <?php if (!$isSuper): ?>
            <fieldset><legend>Allowed days and hours (empty = any time)</legend>
                <div class="sec-days"><?php foreach (Security::DAYS as $n => $d): ?><label style="font-weight:400"><input type="checkbox" name="days[]" value="<?= $n ?>"<?= checked(in_array((string) $n, array_map('strval', (array) $days), true)) ?>> <?= e($d) ?></label><?php endforeach; ?></div>
                <div class="grid-2"><label>From <input type="time" name="allowed_from" value="<?= e(substr((string) $v('allowed_from'), 0, 5)) ?>"></label><label>To <input type="time" name="allowed_to" value="<?= e(substr((string) $v('allowed_to'), 0, 5)) ?>"></label></div>
            </fieldset>
            <label>Only from these networks (empty = anywhere) <input name="allowed_networks" maxlength="500" value="<?= e($v('allowed_networks')) ?>" placeholder="e.g. 192.168.1.0/24, 41.66.10.5"></label>
            <?php endif; ?>
        </div>
    </div>

    <div class="sec-filter">
        <label class="adm-search" for="role-perm-q">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4 4"/></svg>
            <input type="search" id="role-perm-q" data-perm-search="cards" value="" placeholder="Find a permission, e.g. fees or welfare" aria-label="Find a permission">
        </label>
        <span class="hint"><strong class="perm-count"><?= $isSuper ? $permTotal : $permOn ?></strong> of <?= $permTotal ?> permissions <?= $isSuper ? 'always on' : 'on for this role' ?></span>
    </div>
    <div class="perm-grid">
    <?php foreach (Permissions::CATALOG as $module => $list): ?>
        <section class="card perm-card">
            <h3><?= e($module) ?></h3>
            <?php foreach ($list as $p => [$label, $desc, $risk]): $lock = $isSuper ? 'Always' : Permissions::lockReason($p, $kind, $key); $on = $isSuper || in_array($p, (array) $checkedPerms, true) || ($p === 'staff' && $kind === 'staff'); ?>
            <label class="perm-item<?= $lock && !$isSuper ? ' is-locked' : '' ?>">
                <input type="checkbox" name="perms[]" value="<?= e($p) ?>"<?= checked($on && ($isSuper || !$lock || $p === 'staff')) ?><?= $lock || ($p === 'staff' && $kind === 'staff') ? ' disabled' : '' ?>>
                <span><strong><?= e($label) ?></strong><?= $risk === 'high' ? ' <span class="sec-dot" title="Sensitive permission" aria-label="Sensitive permission">●</span>' : '' ?><?= $lock && !$isSuper ? ' <small class="muted">(' . e($lock) . ')</small>' : '' ?><br><small class="muted"><?= e($desc) ?></small></span>
            </label>
            <?php endforeach; ?>
            <p class="perm-empty" hidden>No permissions here match that search.</p>
        </section>
    <?php endforeach; ?>
    </div>
    <div class="sec-save">
        <button class="btn btn-primary" type="submit"><?= $isNew ? 'Create role' : 'Save role' ?></button>
        <a class="btn btn-ghost" href="<?= e(url('security')) ?>">Cancel</a>
        <span class="hint"><span class="sec-dot" aria-hidden="true">●</span> = sensitive permission. Approve + pay requisitions, and prepare + approve payroll, cannot be given to the same role.</span>
    </div>
</form>

<?php if (!$isNew): ?>
<div class="card sec-people" style="padding:0">
    <h2>People with this role</h2>
    <div class="table-wrap"><table>
        <tr><th>Name</th><th>Sign-in</th><th>Status</th><th>2-step</th><th>Last sign-in</th></tr>
        <?php foreach ($users as $u): ?><tr<?= (int) $u['is_active'] ? '' : ' class="muted"' ?>><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= (int) $u['is_active'] ? badge('Active', 'good') : badge('Off', 'bad') ?></td><td><?= $u['totp_enabled_at'] ? badge('On', 'good') : '—' ?></td><td><small><?= e(fmt_date($u['last_login_at'], 'd M Y H:i')) ?></small></td></tr><?php endforeach; ?>
        <?php if (!$users): ?><tr><td colspan="5" class="muted">Nobody has this role yet.</td></tr><?php endif; ?>
    </table></div>
</div>
<?php if (!(int) $role['is_system']): ?>
<form method="post" action="<?= e(url('security/role/delete')) ?>" class="card sec-danger" data-confirm="Delete the role &quot;<?= e($role['name']) ?>&quot;?"><?= csrf_field() ?><input type="hidden" name="key" value="<?= e($key) ?>">
    <div><strong>Delete this role</strong><br><small class="muted">Only possible when nobody has it.</small></div>
    <button class="btn btn-danger" type="submit">Delete role</button>
</form>
<?php endif; ?>
<?php endif; ?>

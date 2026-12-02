<div class="page-head">
    <div><h1>Staff records</h1></div>
    <div class="actions"><a class="btn" href="<?= e(url('users')) ?>">Manage staff accounts</a><a class="btn btn-primary" href="<?= e(url('teacher-records/create')) ?>">+ Add teacher</a></div>
</div>
<nav class="seg">
    <?php foreach (['all' => 'All staff', 'teaching' => 'Teaching', 'non_teaching' => 'Support staff'] as $k => $lbl): ?>
    <a href="<?= e(url('teacher-records', $k === 'all' ? [] : ['show' => $k])) ?>"<?= $show === $k ? ' class="active"' : '' ?>><?= e($lbl) ?></a>
    <?php endforeach; ?>
</nav>
<div class="card" style="padding:0">
    <div class="table-wrap"><table>
        <thead><tr><th>Staff no.</th><th>Name</th><th>Type</th><th>Position</th><th>Employment</th><th>Phone</th><th>Login</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($rows as $record): $teach = $record['category'] === 'teaching'; ?>
        <tr<?= (int) $record['is_active'] ? '' : ' class="muted"' ?>>
            <td><?= e($record['staff_no']) ?></td>
            <td><strong><?= e($record['name']) ?></strong></td>
            <td><?= $teach ? 'Teaching' : 'Support' ?></td>
            <td><?= e($record['position']) ?></td>
            <td><?= e(Payroll::EMPLOYMENT[$record['employment']] ?? $record['employment']) ?></td>
            <td><?= e($record['phone'] ?? '') ?></td>
            <td><?= e($record['email'] ?? 'No linked login') ?></td>
            <td><?= (int) $record['is_active'] ? 'Active' : 'Archived' ?></td>
            <td><div class="actions">
                <?php if ($teach): ?>
                    <a class="btn btn-sm" href="<?= e(url('teacher-records/' . $record['id'] . '/edit')) ?>">Edit</a>
                    <?php if ((int) $record['is_active']): ?><form method="post" action="<?= e(url('teacher-records/' . $record['id'] . '/archive')) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-ghost" type="submit" data-confirm-click="Archive this staff record? The login and class assignments will remain unchanged.">Archive</button></form><?php endif; ?>
                <?php elseif (can('payroll.manage')): ?>
                    <a class="btn btn-sm" href="<?= e(url('payroll/staff/' . $record['id'])) ?>">Edit in Payroll</a>
                <?php endif; ?>
            </div></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="9" class="muted">No staff records yet.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>

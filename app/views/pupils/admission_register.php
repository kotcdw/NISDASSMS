<?php
/** GES-style admission register for an academic year (optionally one class). */
$docTitle = 'ADMISSION REGISTER';
$className = '';
foreach ($classes as $c) {
    if ((int) $c['id'] === $classId) {
        $className = (string) $c['name'];
    }
}
$docSub = $year['name'] . ' · ' . ($className !== '' ? $className : ($scoped ? 'Classes in your care' : 'Whole school'));
$total = count($pupils);
$girls = $total - $boys;
$new = count(array_filter($pupils, static fn($p) => $p['admitted_on'] >= $year['start_date'] && $p['admitted_on'] <= $year['end_date']));
?>
<div class="adm-reg-filter no-print">
    <form method="get" action="<?= e(url('pupils/admission-register')) ?>" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:0">
        <label>Year
            <select name="year">
                <?php foreach ($years as $y): ?><option value="<?= (int) $y['id'] ?>"<?= selected($y['id'], $year['id']) ?>><?= e($y['name']) ?></option><?php endforeach; ?>
            </select>
        </label>
        <label>Class
            <select name="class">
                <option value="0">All classes</option>
                <?php foreach ($classes as $c): ?><option value="<?= (int) $c['id'] ?>"<?= selected($c['id'], $classId) ?>><?= e($c['name']) ?></option><?php endforeach; ?>
            </select>
        </label>
        <label><input type="checkbox" name="all" value="1"<?= $showAll ? ' checked' : '' ?>> Include students who left</label>
        <button type="submit" style="padding:4px 10px;border:1px solid #173b6b;border-radius:4px;background:#173b6b;color:#fff;font:inherit;font-size:12px">Show register</button>
    </form>
</div>
<div class="card-page doc-page landscape">
    <?php require dirname(__DIR__) . '/fees/_doc_head.php'; ?>
    <p class="adm-reg-summary">
        <span><strong><?= $total ?></strong> learner<?= $total === 1 ? '' : 's' ?></span>
        <span><?= $boys ?> boys · <?= $girls ?> girls</span>
        <span><strong><?= $new ?></strong> admitted in this year</span>
        <?php if ($showAll): ?><span>Includes students who have left</span><?php endif; ?>
        <span>Printed <?= e(date('d M Y H:i')) ?></span>
    </p>
    <table class="adm-reg">
        <thead>
            <tr>
                <th class="c">#</th>
                <th>Admission no.</th>
                <th>Name of learner</th>
                <th class="c">Sex</th>
                <th class="c">Date of birth</th>
                <th>Class</th>
                <th class="c">Date admitted</th>
                <th>Parent / guardian</th>
                <th>Contact</th>
                <th>Previous school</th>
                <th>Birth cert. no.</th>
                <th>Ghana Card no.</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($pupils as $i => $p): $name = trim($p['last_name'] . ' ' . $p['first_name'] . ' ' . ($p['middle_name'] ?? '')); ?>
            <tr>
                <td class="c"><?= $i + 1 ?></td>
                <td><?= e($p['admission_no']) ?></td>
                <td><strong><?= e($name) ?></strong></td>
                <td class="c"><?= $p['gender'] === 'male' ? 'M' : 'F' ?></td>
                <td class="c"><?= e(fmt_date($p['date_of_birth'], 'd/m/Y')) ?></td>
                <td><?= e($p['class_name']) ?></td>
                <td class="c"><?= e(fmt_date($p['admitted_on'], 'd/m/Y')) ?></td>
                <td><?= e($p['guardian_name'] ?? '') ?: '—' ?></td>
                <td><?= e($p['guardian_phone'] ?? '') ?: '—' ?></td>
                <td><?= e($p['previous_school'] ?? '') ?: '—' ?></td>
                <td><?= e($p['birth_cert_no'] ?? '') ?: '—' ?></td>
                <td><?= e($p['ghana_card_no'] ?? '') ?: '—' ?></td>
                <td><?= $p['status'] === 'active' ? '' : e(ucfirst((string) $p['status']) . ($p['left_on'] ? ' · ' . fmt_date($p['left_on'], 'd/m/Y') : '')) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$pupils): ?><tr><td colspan="13" style="text-align:center;padding:24px;color:#555">No students on this register yet.</td></tr><?php endif; ?>
        </tbody>
    </table>
    <p style="font-size:9px;color:#4b5563;margin:8px 0 0">This is the school's own register, kept from the learner records in NISDAS. Check the current GES/district admission-register template before submitting a copy to the office.</p>
    <div class="rc-sign">
        <div><span></span>Prepared by</div>
        <div><span></span>Head Teacher</div>
        <div><span></span>Date / school stamp</div>
    </div>
    <p style="font-size:9px;color:#6b7280">Confidential learner record. Format checked against the GES template on ____________________.</p>
</div>

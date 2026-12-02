<?php
/* Analytics landing: the detailed school reports as a clean hub. */
$desc = [
    'enrolment'  => 'Students on roll by class, level and gender',
    'attendance' => 'Attendance rates and absentees over the term',
    'academic'   => 'Class and subject performance, pass rates',
    'fees'       => 'Fees billed, collected and outstanding by class',
    'money'      => 'Income, spending and the cash position',
    'census'     => 'Enrolment, ages, SEN and staff for the GES/EMIS return',
];
?>
<div class="page-head">
    <div><h1>Analytics</h1></div>
    <div class="actions"><a class="btn btn-ghost" href="<?= e(url('dashboard')) ?>">Dashboard</a></div>
</div>
<div class="fin-dir">
    <section class="fin-dir-group">
        <div class="fin-dir-items">
        <?php foreach (AnalyticsController::TABS as $k => [$label, $perm]): if (!can($perm)) continue; ?>
            <a class="fin-dir-item" href="<?= e(url('analytics', ['tab' => $k])) ?>">
                <span class="fin-dir-label"><?= e($label) ?></span>
                <span class="fin-dir-desc"><?= e($desc[$k] ?? '') ?></span>
            </a>
        <?php endforeach; ?>
        <?php if (Analytics::growthCards() && can('analytics.view')): ?>
            <a class="fin-dir-item" href="<?= e(url('analytics/growth')) ?>">
                <span class="fin-dir-label">School growth</span>
                <span class="fin-dir-desc">Enrolment, income and collection over the last five years</span>
            </a>
        <?php endif; ?>
        </div>
    </section>
</div>

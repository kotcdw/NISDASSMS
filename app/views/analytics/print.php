<?php $print = true; $docTitle = strtoupper(AnalyticsController::TABS[$tab][0]) . ' REPORT'; $docSub = ($term['year_name'] ?? '') . ' · ' . ($term['name'] ?? ''); ?>
<div class="card-page doc-page">
    <?php require dirname(__DIR__) . '/fees/_doc_head.php'; ?>
    <div class="print-tables"><?php require __DIR__ . '/_body.php'; ?></div>
    <p style="font-size:.8rem;color:#555">Printed <?= e(date('d M Y H:i')) ?></p>
<?php if ($tab === 'census'): ?>
    <div style="margin-top:10px;padding:8px 10px;border:1px solid #d8dfea;background:#f7f9fc;font-size:.8rem;color:#4b5563">
        <strong>Note:</strong> This is a preparation summary compiled from the school's own records. It is <em>not</em> a validated GES/EMIS return — transcribe and check it against the current official census template before submission.
    </div>
    <div class="rc-sign" style="margin-top:12px">
        <div><span></span>Prepared by (name / signature)</div>
        <div><span></span>Checked by (Academic Coordinator)</div>
        <div><span></span>Head Teacher / Proprietor</div>
    </div>
    <div class="rc-sign" style="margin-top:8px">
        <div><span></span>Date</div>
        <div><span></span>District office received (stamp &amp; date)</div>
        <div><span></span>Notes</div>
    </div>
<?php else: ?>
    <div class="rc-sign"><div><span></span>Prepared by</div><div><span></span>Head Teacher</div></div>
<?php endif; ?>
</div>

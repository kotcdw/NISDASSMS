<div class="page-head"><div><h1>Import from Excel or Word</h1></div></div>
<?php if (!empty($_GET['slips'])): ?><div class="alert alert-success">Staff sign-in slips are ready. <a class="btn btn-sm btn-primary" href="<?= e(url('logins/slips')) ?>" target="_blank" rel="noopener">Print slips</a></div><?php endif; ?>
<?php foreach ($kinds as $key => $k): ?>
<div class="card" id="imp-<?= e($key) ?>"<?= ($focus ?? '') === $key ? ' style="border:2px solid var(--primary)"' : '' ?>>
    <h2><?= e($k['label']) ?></h2>
    <form method="post" action="<?= e(url('imports')) ?>" enctype="multipart/form-data" class="filters" style="margin:.4rem 0 .6rem">
        <?= csrf_field() ?><input type="hidden" name="kind" value="<?= e($key) ?>">
        <input type="file" name="file" accept=".xlsx,.docx,.csv" required aria-label="File for <?= e($k['label']) ?>">
        <button class="btn btn-primary" type="submit">Upload &amp; check</button>
        <?= export_menu(url('imports/template', ['kind' => $key]), 'Download template', 'btn btn-ghost') ?>
    </form>
</div>
<?php endforeach; ?>

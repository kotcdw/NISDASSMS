<?php
$tools = array_filter([
    ['promotion', 'Year-end promotion', 'promotion.manage'], ['imports', 'Import from Excel', 'imports.manage'],
    ['practice', 'Practice copy', 'users.manage'],
    ['portal', 'Parent portal (preview)', Auth::role() === 'super_admin' ? 'portal.parent' : '-'], ['learn', 'Student quizzes (preview)', Auth::role() === 'super_admin' ? 'quiz.take' : '-'],
], fn($t) => $t[2] !== '-' && can($t[2]));
$bgm = setting('bg_mode', 'school');
?>
<div class="page-head set-head">
    <div>
        <div class="breadcrumb">Administration / School setup</div>
        <h1>School details</h1>
    </div>
    <div class="actions">
        <?php if ($tools): ?>
            <details class="menu-btn"><summary class="btn">Tools ▾</summary><div>
                <?php foreach ($tools as [$r, $l]): ?><a href="<?= e(url($r)) ?>"><?= e($l) ?></a><?php endforeach; ?>
            </div></details>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/_tabs.php'; ?>

<form method="post" action="<?= e(url('setup/school')) ?>" class="form set-form">
    <?= csrf_field() ?>
    <div class="set-grid">
        <section class="card set-card">
            <h2>School identity</h2>
            <p class="muted">How the school is named on official documents.</p>
            <label class="required">School name <input name="school_name" required value="<?= e(old('school_name', $s['school_name'] ?? '')) ?>"><?= field_error('school_name') ?></label>
            <label>Motto <input name="school_motto" value="<?= e(old('school_motto', $s['school_motto'] ?? '')) ?>"></label>
            <label>Postal / digital address <input name="school_address" placeholder="e.g. P.O. Box · GA-123-4567" value="<?= e(old('school_address', $s['school_address'] ?? '')) ?>"></label>
            <div class="grid-2">
                <label>GRA TIN<input name="school_tin" maxlength="20" placeholder="e.g. C0012345678" value="<?= e(old('school_tin', $s['school_tin'] ?? '')) ?>"><?= field_error('school_tin') ?></label>
                <label class="required">Admission number prefix <input name="admission_prefix" maxlength="8" value="<?= e(old('admission_prefix', $s['admission_prefix'] ?? 'NIS')) ?>"><?= field_error('admission_prefix') ?></label>
            </div>
        </section>
        <section class="card set-card">
            <h2>Contact &amp; online</h2>
            <p class="muted">Used for receipts, notices and parent enquiries.</p>
            <div class="grid-2">
                <label>Phone <input name="school_phone" value="<?= e(old('school_phone', $s['school_phone'] ?? '')) ?>"></label>
                <label>Email <input type="email" name="school_email" value="<?= e(old('school_email', $s['school_email'] ?? '')) ?>"><?= field_error('school_email') ?></label>
            </div>
            <div class="set-switches">
                <label class="mod-row"><span class="mod-text"><strong>Online applications</strong><small class="muted">Let parents apply from the public form.</small></span><span class="toggle"><input type="checkbox" name="online_admission_open" value="1"<?= checked(($s['online_admission_open'] ?? '1') === '1') ?>><span class="toggle-ui" aria-hidden="true"></span></span></label>
                <label class="mod-row"><span class="mod-text"><strong>Sabbath event warning</strong><small class="muted">Warn when scheduling events on Sabbath.</small></span><span class="toggle"><input type="checkbox" name="sabbath_guard" value="1"<?= checked(($s['sabbath_guard'] ?? '1') === '1') ?>><span class="toggle-ui" aria-hidden="true"></span></span></label>
            </div>
        </section>
    </div>
    <div class="set-save"><button class="btn btn-primary" type="submit">Save school details</button></div>
</form>

<div class="set-grid set-media">
    <section class="card set-card">
        <h2>School logo / crest</h2>
        <p class="muted">Shown on the sign-in page, reports and receipts.</p>
        <div class="set-media-row">
            <img src="<?= e(logo_url()) ?>" alt="School crest" style="width:80px;height:80px;object-fit:contain;border:1px solid var(--line);border-radius:10px;background:#fff">
            <form method="post" action="<?= e(url('setup/logo')) ?>" enctype="multipart/form-data" class="filters" style="margin:0">
                <?= csrf_field() ?>
                <label>New crest <input type="file" name="logo" accept=".png,.jpg,.jpeg" required></label>
                <button class="btn btn-primary" type="submit">Upload</button>
            </form>
        </div>
        <?php if (setting('school_logo')): ?>
            <form method="post" action="<?= e(url('setup/logo')) ?>" class="set-remove"><?= csrf_field() ?><input type="hidden" name="remove" value="1"><button class="btn btn-ghost btn-sm" type="submit">Use the built-in crest again</button></form>
        <?php endif; ?>
    </section>
    <section class="card set-card">
        <h2>Background picture</h2>
        <p class="muted">The picture behind the sign-in page.</p>
        <form method="post" action="<?= e(url('setup/background')) ?>" enctype="multipart/form-data" class="form">
            <?= csrf_field() ?>
            <div class="set-media-row">
                <?php if (bg_art_url()): ?><img src="<?= e(bg_art_url()) ?>" alt="Current background picture" style="width:180px;max-width:100%;border-radius:10px;border:1px solid var(--line)"><?php endif; ?>
                <div class="set-bg-opts">
                    <label>Background style
                        <select name="bg_mode">
                            <option value="school"<?= selected($bgm, 'school') ?>>School photo</option>
                            <option value="illustration"<?= selected($bgm, 'illustration') ?>>Illustration</option>
                            <option value="photo"<?= selected($bgm, 'photo') ?><?= setting('bg_photo') ? '' : ' disabled' ?>>Our own photo<?= setting('bg_photo') ? '' : ' (upload one first)' ?></option>
                            <option value="off"<?= selected($bgm, 'off') ?>>None</option>
                        </select>
                    </label>
                    <label>Upload photo<input type="file" name="bg_photo" accept=".png,.jpg,.jpeg"></label>
                    <button class="btn btn-primary" type="submit">Save background</button>
                </div>
            </div>
        </form>
    </section>
</div>

<?php
/**
 * Students workspace: status at a glance, focused filters, and a spreadsheet list that sorts and exports.
 * Column visibility is set by Administration > School setup > List columns.
 */
$types = ['age' => 'num', 'dob' => 'date', 'admitted' => 'date'];
$show = array_flip(ListColumns::on('students'));
$cols = array_intersect_key(ListColumns::LISTS['students'][2], $show);
$statusLabels = ['active' => 'Active', 'withdrawn' => 'Withdrawn', 'transferred' => 'Transferred', 'graduated' => 'Graduated'];
$currentStatus = in_array($status, ['active', 'withdrawn', 'transferred', 'graduated'], true) ? $status : 'all';
$params = static function (array $extra = []) use ($classId, $category, $q): array {
    return array_filter($extra + ['class' => $classId, 'category' => $category, 'q' => $q], static fn($v) => $v !== '' && $v !== 0 && $v !== null);
};
$clearUrl = e(url('pupils'));
$initials = static fn(array $p) => e(mb_strtoupper(mb_substr((string) $p['first_name'], 0, 1) . mb_substr((string) $p['last_name'], 0, 1)));
$tabs = ['' => 'All students', 'active' => 'Active', 'withdrawn' => 'Withdrawn', 'transferred' => 'Transferred', 'graduated' => 'Graduated'];
$tabCount = static fn(string $s) => $s === '' ? (int) $summary['total'] : (int) ($statusCounts[$s] ?? 0);
?>
<div class="page-head adm-head stu-head">
    <div>
        <h1>Students</h1>
    </div>
    <div class="actions adm-head-actions">
        <?php if (can('imports.manage')): ?><a class="btn" href="<?= e(url('imports')) ?>">Import from Excel</a><?php endif; ?>
        <?= export_grid_menu('Export', 'students') ?>
        <details class="menu-btn"><summary class="btn">Print</summary><div>
            <a href="<?= e(url('pupils/admission-register')) ?>" target="_blank">Admission register</a>
            <a href="<?= e(url('pupils/class-list')) ?>" target="_blank">Class lists</a>
            <a href="<?= e(url('pupils/id-cards')) ?>" target="_blank">ID cards</a>
        </div></details>
        <?php if (can('admission.manage')): ?><a class="btn btn-primary" href="<?= e(url('admission/create')) ?>"><span aria-hidden="true">+</span> Admit a student</a><?php endif; ?>
    </div>
</div>

<div class="xgrid-box adm-list stu-list" data-xgrid="students" data-xgrid-file="students">
    <div class="adm-toolbar">
        <label class="adm-search" for="stu-q">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4 4"/></svg>
            <input type="search" id="stu-q" data-xg-search value="<?= e($q) ?>" placeholder="Search name or admission number" aria-label="Search students">
        </label>
        <form method="get" class="adm-filters" data-autosubmit>
            <label class="sr-only" for="stu-status">Status</label>
            <select id="stu-status" name="status" aria-label="Status">
                <?php foreach ($tabs as $s => $label): $val = $s === '' ? 'all' : $s; ?>
                    <option value="<?= e($val) ?>"<?= selected($val, $currentStatus) ?>><?= e($label) ?><?= $tabCount($s) ? ' (' . $tabCount($s) . ')' : '' ?></option>
                <?php endforeach; ?>
            </select>
            <label class="sr-only" for="stu-class">Class</label>
            <select id="stu-class" name="class" aria-label="Class">
                <option value="0">All classes</option>
                <?php foreach ($classes as $c): ?><option value="<?= (int) $c['id'] ?>"<?= selected($c['id'], $classId) ?>><?= e($c['name']) ?></option><?php endforeach; ?>
            </select>
            <label class="sr-only" for="stu-level">Level</label>
            <select id="stu-level" name="category" aria-label="Level">
                <option value="">All levels</option>
                <?php foreach (['creche' => 'Creche', 'kg' => 'KG', 'primary' => 'Primary', 'jhs' => 'JHS'] as $k => $n): ?><option value="<?= e($k) ?>"<?= selected($k, $category) ?>><?= e($n) ?></option><?php endforeach; ?>
            </select>
        </form>
        <span class="xg-count" data-xg-count data-xg-noun="students" aria-live="polite"><?= count($pupils) ?> students</span>
        <?php if ($classId): ?>
            <details class="xg-cols xg-print"><summary class="btn btn-sm">Print</summary><div>
                <a href="<?= e(url('pupils/class-list', ['class' => $classId])) ?>" target="_blank">Class list</a>
                <a href="<?= e(url('pupils/class-list', ['class' => $classId, 'cols' => 10])) ?>" target="_blank">Blank mark sheet</a>
                <a href="<?= e(url('pupils/id-cards', ['class' => $classId])) ?>" target="_blank">ID cards</a>
                <a href="<?= e(url('pupils/admission-register', ['class' => $classId])) ?>" target="_blank">Admission register</a>
            </div></details>
        <?php endif; ?>
        <?php if ($filtered): ?><a class="btn btn-ghost btn-sm" href="<?= $clearUrl ?>">Clear filters</a><?php endif; ?>
    </div>

    <div class="xg-scroll">
        <table class="xgrid stu-table xgrid-excel">
            <caption class="sr-only">Students<?= $yearName !== '' ? ' for ' . e($yearName) : '' ?></caption>
            <thead>
                <tr>
                    <th class="xg-n" scope="col">#</th>
                    <?php foreach ($cols as $k => [$t]): ?>
                        <th scope="col" data-c="<?= e($k) ?>" data-type="<?= $types[$k] ?? 'text' ?>"><button type="button" class="xg-sort" title="Sort by <?= e($t) ?>"><?= e($t) ?><span class="xg-arrow" aria-hidden="true"></span></button></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($pupils as $i => $p): $href = e(url('pupils/' . $p['id'])); $dob = (string) $p['date_of_birth']; ?>
                <tr>
                    <td class="xg-n"><?= $i + 1 ?></td>
                    <?php if (isset($show['adm'])): ?><td data-c="adm"><a class="adm-ref" href="<?= $href ?>"><?= e($p['admission_no']) ?></a></td><?php endif; ?>
                    <?php if (isset($show['surname'])): ?>
                        <td data-c="surname">
                            <span class="adm-person">
                                <span class="adm-avatar" data-gender="<?= e($p['gender']) ?>" aria-hidden="true"><?= $initials($p) ?></span>
                                <a href="<?= $href ?>"><strong><?= e($p['last_name']) ?></strong></a>
                            </span>
                        </td>
                    <?php endif; ?>
                    <?php if (isset($show['first'])): ?><td data-c="first"><?= e(trim($p['first_name'] . ' ' . ($p['middle_name'] ?? ''))) ?></td><?php endif; ?>
                    <?php if (isset($show['class'])): ?><td data-c="class"><span class="stu-class"><?= e($p['class_name'] ?? '—') ?></span></td><?php endif; ?>
                    <?php if (isset($show['gender'])): ?><td data-c="gender"><span class="adm-gender" data-gender="<?= e($p['gender']) ?>"><?= e(ucfirst((string) $p['gender'])) ?></span></td><?php endif; ?>
                    <?php if (isset($show['age'])): ?><td data-c="age" class="num" data-s="<?= $dob ? (int) ((time() - strtotime($dob)) / 86400) : '' ?>"><?= e(age_from($p['date_of_birth'])) ?></td><?php endif; ?>
                    <?php if (isset($show['dob'])): ?><td data-c="dob" data-s="<?= e($dob) ?>"><?= $dob ? e(fmt_date($dob, 'd/m/Y')) : '' ?></td><?php endif; ?>
                    <?php if (isset($show['parent'])): ?><td data-c="parent"><?= e($p['guardian_name'] ?? '—') ?></td><?php endif; ?>
                    <?php if (isset($show['phone'])): ?><td data-c="phone"><?= $p['guardian_phone'] ? '<a class="adm-phone" href="tel:' . e($p['guardian_phone']) . '">' . e($p['guardian_phone']) . '</a>' : '—' ?></td><?php endif; ?>
                    <?php if (isset($show['house'])): ?><td data-c="house"><?= e($p['house'] ?? '') ?></td><?php endif; ?>
                    <?php if (isset($show['church'])): ?><td data-c="church"><?= e($p['denomination'] ?? '') ?></td><?php endif; ?>
                    <?php if (isset($show['admitted'])): ?><td data-c="admitted" data-s="<?= e((string) $p['admitted_on']) ?>"><?= $p['admitted_on'] ? e(fmt_date($p['admitted_on'], 'd/m/Y')) : '' ?></td><?php endif; ?>
                    <?php if (isset($show['status'])): ?><td data-c="status"><span class="stu-status" data-status="<?= e($p['status']) ?>"><?= e($statusLabels[$p['status']] ?? ucfirst((string) $p['status'])) ?></span></td><?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="adm-empty" data-xg-empty data-server-filtered="<?= $narrowed ? '1' : '0' ?>"<?= $pupils ? ' hidden' : '' ?>>
            <span class="adm-empty-ico" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg>
            </span>
            <div data-adm-empty-default>
                <h2>No students yet</h2>
            </div>
            <div data-adm-empty-filtered hidden>
                <h2>No students match these filters</h2>
                <p>Try another status tab, class or level, or clear the filters to see every student<?= $yearName !== '' ? ' for ' . e($yearName) : '' ?>.</p>
                <div class="adm-empty-actions"><a class="btn btn-primary" href="<?= $clearUrl ?>">Clear filters</a></div>
            </div>
        </div>
    </div>
</div>

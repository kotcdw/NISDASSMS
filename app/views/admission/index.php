<?php
/**
 * Admission workspace: pipeline at a glance, focused filters, and a spreadsheet list that sorts and exports.
 * Column visibility is set by Administration > School setup > List columns.
 */
$types = ['age' => 'num', 'received' => 'date'];
$show = array_flip(ListColumns::on('admission'));
$cols = array_intersect_key(ListColumns::LISTS['admission'][2], $show);

$params = static function (array $extra = []) use ($yid): array {
    return array_filter($extra + ['year' => $yid], static fn($v) => $v !== '' && $v !== 0 && $v !== null);
};
$clearUrl = e(url('admission', ['year' => $yid]));
$initials = static fn(array $a) => e(mb_strtoupper(mb_substr((string) $a['first_name'], 0, 1) . mb_substr((string) $a['last_name'], 0, 1)));
$rate = $summary['total'] > 0 ? (int) round(($summary['enrolled'] + $summary['offers']) / $summary['total'] * 100) : 0;
?>
<div class="page-head adm-head">
    <div>
        <h1>Admission</h1>
    </div>
    <div class="actions adm-head-actions">
        <?php if (can('admission.manage')): ?>
            <a class="btn btn-primary" href="<?= e(url('admission/create')) ?>"><span aria-hidden="true">+</span> Student Registration</a>
        <?php endif; ?>
    </div>
</div>

<div class="xgrid-box adm-list" data-xgrid="admission" data-xgrid-file="applications">
    <div class="adm-toolbar">
        <label class="adm-search" for="adm-q">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4 4"/></svg>
            <input type="search" id="adm-q" data-xg-search value="<?= e($q) ?>" placeholder="Search name, reference, parent or phone" aria-label="Search applications">
        </label>
        <form method="get" class="adm-filters" data-autosubmit>
            <?php if (count($years) > 1): ?>
                <label class="sr-only" for="adm-year">Academic year</label>
                <select id="adm-year" name="year" aria-label="Academic year">
                    <?php foreach ($years as $y): ?><option value="<?= (int) $y['id'] ?>"<?= selected($y['id'], $yid) ?>><?= e($y['name']) ?></option><?php endforeach; ?>
                </select>
            <?php else: ?>
                <input type="hidden" name="year" value="<?= (int) $yid ?>">
            <?php endif; ?>
            <label class="sr-only" for="adm-stage">Stage</label>
            <select id="adm-stage" name="stage" aria-label="Stage">
                <option value="">All stages<?= $summary['total'] ? ' (' . (int) $summary['total'] . ')' : '' ?></option>
                <?php foreach (array_merge(Admission::FLOW, ['rejected', 'withdrawn']) as $s): ?>
                    <option value="<?= e($s) ?>"<?= selected($s, $stage) ?>><?= e(Admission::label($s)) ?><?= !empty($counts[$s]) ? ' (' . (int) $counts[$s] . ')' : '' ?></option>
                <?php endforeach; ?>
            </select>
            <label class="sr-only" for="adm-level">Class</label>
            <select id="adm-level" name="level" aria-label="Class">
                <option value="0">All classes</option>
                <?php foreach ($levels as $l): ?>
                    <option value="<?= (int) $l['id'] ?>"<?= selected($l['id'], $level) ?>><?= e($l['name']) ?><?= !empty($levelCounts[$l['id']]) ? ' (' . (int) $levelCounts[$l['id']] . ')' : '' ?></option>
                <?php endforeach; ?>
            </select>
        </form>
        <?php if ($filtered): ?><a class="btn btn-ghost btn-sm" href="<?= $clearUrl ?>">Clear filters</a><?php endif; ?>
    </div>

    <div class="xg-scroll">
        <table class="xgrid adm-table xgrid-excel">
            <caption class="sr-only">Applications<?= $yearName !== '' ? ' for ' . e($yearName) : '' ?></caption>
            <thead>
                <tr>
                    <th class="xg-n" scope="col">#</th>
                    <?php foreach ($cols as $k => [$t]): ?>
                        <th scope="col" data-c="<?= e($k) ?>" data-type="<?= $types[$k] ?? 'text' ?>"><button type="button" class="xg-sort" title="Sort by <?= e($t) ?>"><?= e($t) ?><span class="xg-arrow" aria-hidden="true"></span></button></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($apps as $i => $a): $href = e(url('admission/' . $a['id'])); $dob = (string) $a['date_of_birth']; ?>
                <tr>
                    <td class="xg-n"><?= $i + 1 ?></td>
                    <?php if (isset($show['ref'])): ?><td data-c="ref"><a class="adm-ref" href="<?= $href ?>"><?= e($a['ref_no']) ?></a></td><?php endif; ?>
                    <?php if (isset($show['name'])): ?>
                        <td data-c="name">
                            <span class="adm-person">
                                <span class="adm-avatar" data-gender="<?= e($a['gender']) ?>" aria-hidden="true"><?= $initials($a) ?></span>
                                <a href="<?= $href ?>"><?= e(full_name($a)) ?></a>
                            </span>
                        </td>
                    <?php endif; ?>
                    <?php if (isset($show['gender'])): ?><td data-c="gender"><span class="adm-gender" data-gender="<?= e($a['gender']) ?>"><?= e(ucfirst((string) $a['gender'])) ?></span></td><?php endif; ?>
                    <?php if (isset($show['class'])): ?><td data-c="class"><?= e($a['level_name']) ?></td><?php endif; ?>
                    <?php if (isset($show['age'])): ?><td data-c="age" class="num" data-s="<?= $dob ? (int) ((time() - strtotime($dob)) / 86400) : '' ?>"><?= e(age_from($a['date_of_birth'])) ?></td><?php endif; ?>
                    <?php if (isset($show['parent'])): ?><td data-c="parent"><?= e($a['guardian_name']) ?></td><?php endif; ?>
                    <?php if (isset($show['phone'])): ?><td data-c="phone"><?= $a['guardian_phone'] ? '<a class="adm-phone" href="tel:' . e($a['guardian_phone']) . '">' . e($a['guardian_phone']) . '</a>' : '—' ?></td><?php endif; ?>
                    <?php if (isset($show['source'])): ?><td data-c="source"><?= $a['source'] === 'online' ? 'Online' : 'Walk-in' ?></td><?php endif; ?>
                    <?php if (isset($show['stage'])): ?><td data-c="stage"><?= Admission::badge($a['stage']) ?></td><?php endif; ?>
                    <?php if (isset($show['received'])): ?><td data-c="received" data-s="<?= e((string) $a['created_at']) ?>"><time datetime="<?= e((string) $a['created_at']) ?>" title="<?= e(fmt_date($a['created_at'], 'j M Y, H:i')) ?>"><?= e(fmt_date($a['created_at'])) ?></time></td><?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="adm-empty" data-xg-empty data-server-filtered="<?= $filtered ? '1' : '0' ?>"<?= $apps ? ' hidden' : '' ?>>
            <span class="adm-empty-ico" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg>
            </span>
            <div data-adm-empty-default>
                <h2>No applications yet</h2>
                <p>Register a student at the counter, import a list, or share the online application form with parents to start receiving applications.</p>
                <div class="adm-empty-actions">
                    <?php if (can('admission.manage')): ?><a class="btn btn-primary" href="<?= e(url('admission/create')) ?>"><span aria-hidden="true">+</span> Student Registration</a><?php endif; ?>
                    <?php if (can('imports.manage')): ?><a class="btn" href="<?= e(url('imports', ['kind' => 'applications']) . '#imp-applications') ?>">Import list</a><?php endif; ?>
                    <a class="btn btn-ghost" href="<?= e(url('apply')) ?>" target="_blank" rel="noopener">Open online form</a>
                </div>
            </div>
            <div data-adm-empty-filtered hidden>
                <h2>No applications match these filters</h2>
                <p>Try another class or stage, or clear the filters to see every applicant for <?= $yearName !== '' ? e($yearName) : 'this year' ?>.</p>
                <div class="adm-empty-actions"><a class="btn btn-primary" href="<?= $clearUrl ?>">Clear filters</a></div>
            </div>
        </div>
    </div>
</div>

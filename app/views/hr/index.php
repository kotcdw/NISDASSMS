<?php /* Staff & HR hub: headcount + one door to every staff feature. Expects $active,$stopped,$teaching,$support,$roles. */ ?>
<div class="page-head">
    <div><h1>Staff &amp; HR</h1></div>
</div>

<div class="fin-dir">
    <?php
    $groups = [
        'Staff directory' => [
            ['teacher-records', 'Staff records', 'Add, view and edit staff profiles', 'teachers.profile.manage'],
            ['users', 'User accounts', 'Staff logins and the role each one has', 'users.manage'],
            ['payroll/staff', 'Staff pay records', 'Salary, allowances and bank details', 'payroll.view'],
        ],
        'Roles & access' => [
            ['security', 'Roles & security', 'Create roles and set what each one can do', 'security.manage'],
            ['teachers', 'Teacher appraisal', 'Termly appraisal of teachers', 'teachers.view'],
            ['teachers/criteria', 'Appraisal criteria', 'What teachers are scored on', 'appraisal.manage'],
        ],
        'Assign work' => [
            ['exams/allocations', 'Subject teachers', 'Who teaches each subject', 'exams.manage'],
            ['setup/classes', 'Class teachers', 'Assign the class teacher for each class', 'app.configure'],
        ],
        'Attendance & time' => [
            ['attendance/staff', 'Staff attendance', 'Who signed in and out today', 'staff_att.view'],
            ['attendance/staff/summary', 'Attendance summary', 'Attendance over a month, with export', 'staff_att.view'],
            ['timesheets', 'Timesheets', 'Hours worked by each staff member', 'timesheets.manage'],
            ['timesheets/shifts', 'Shifts', 'Shift times for non-teaching staff', 'timesheets.manage'],
        ],
        'Leave & development' => [
            ['staff-leave', 'Staff leave', 'Leave requests and balances', 'staff'],
            ['cpd', 'Training (CPD)', 'Workshops and courses attended', 'staff'],
            ['movements', 'Movement book', 'Staff going out during school hours', 'staff'],
        ],
    ];
    foreach ($groups as $gname => $items):
        $visible = array_values(array_filter($items, fn($it) => can($it[3])));
        if (!$visible) continue;
    ?>
    <section class="fin-dir-group">
        <h2 class="fin-dir-head"><?= e($gname) ?></h2>
        <div class="fin-dir-items">
        <?php foreach ($visible as [$route, $label, $desc]): ?>
            <a class="fin-dir-item" href="<?= e(url($route)) ?>">
                <span class="fin-dir-label"><?= e($label) ?></span>
                <span class="fin-dir-desc"><?= e($desc) ?></span>
            </a>
        <?php endforeach; ?>
        </div>
    </section>
    <?php endforeach; ?>
</div>

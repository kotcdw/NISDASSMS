<?php
declare(strict_types=1);

/** Staff & HR hub: headcount at a glance, plus one door to every staff feature. */
class HrController extends Controller
{
    public function index(): void
    {
        $active   = (int) db()->value("SELECT COUNT(*) FROM staff WHERE is_active = 1");
        $stopped  = (int) db()->value("SELECT COUNT(*) FROM staff WHERE is_active = 0");
        $teaching = (int) db()->value("SELECT COUNT(*) FROM staff WHERE is_active = 1 AND category = 'teaching'");
        $support  = (int) db()->value("SELECT COUNT(*) FROM staff WHERE is_active = 1 AND category = 'non_teaching'");
        $roles    = (int) db()->value("SELECT COUNT(*) FROM roles");
        $this->view('hr/index', [
            'title'    => 'Staff & HR',
            'active'   => $active,
            'stopped'  => $stopped,
            'teaching' => $teaching,
            'support'  => $support,
            'roles'    => $roles,
        ]);
    }
}

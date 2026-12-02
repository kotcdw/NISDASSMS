<?php
/* Global navigation sidebar: every module and feature this person can open, grouped (prototype). */
$gnavGroups = Engine::grouped();
$gnavBase = rtrim((string) parse_url(url(''), PHP_URL_PATH), '/');
$gnavRouteOf = static function (string $href) use ($gnavBase): string {
    $p = (string) parse_url($href, PHP_URL_PATH);
    return trim($gnavBase !== '' && str_starts_with($p, $gnavBase) ? substr($p, strlen($gnavBase)) : $p, '/');
};
$gnavActive = static function (string $href) use ($gnavRouteOf, $route): bool {
    $r = $gnavRouteOf($href);
    return $r !== '' && ($route === $r || str_starts_with($route . '/', $r . '/'));
};
$gnavOpen = null;
$gnavBest = -1;
foreach ($gnavGroups as $g => $cells) {
    foreach ($cells as [$lbl, $href]) {
        $r = $gnavRouteOf($href);
        if ($r !== '' && ($route === $r || str_starts_with($route . '/', $r . '/')) && strlen($r) > $gnavBest) {
            [$gnavOpen, $gnavBest] = [$g, strlen($r)];
        }
    }
}
?>
<aside class="gnav" aria-label="All apps and features">
    <a class="gnav-home" href="<?= e(url($isStaff ? 'dashboard' : portal_home())) ?>">
        <img src="<?= e(app_logo_url()) ?>" alt=""><span><?= e(school_name()) ?></span>
    </a>
    <?php if ($isStaff): ?>
    <div class="gnav-links gnav-pinned">
        <a href="<?= e(url('dashboard')) ?>"<?= $route === 'dashboard' || $route === 'dashboard/preview' ? ' class="is-active" aria-current="page"' : '' ?>>
            <span class="gnav-ico"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg></span><span class="gnav-label">Dashboard</span>
        </a>
        <?php if (can('analytics.view')): ?>
        <a href="<?= e(url('analytics')) ?>"<?= str_starts_with($route, 'analytics') ? ' class="is-active" aria-current="page"' : '' ?>>
            <span class="gnav-ico"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><rect x="7" y="11" width="3" height="6"/><rect x="12" y="7" width="3" height="10"/><rect x="17" y="13" width="3" height="4"/></svg></span><span class="gnav-label">Analytics</span>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <nav class="gnav-scroll">
    <?php foreach ($gnavGroups as $g => $cells): ?>
        <details class="gnav-group"<?= $g === $gnavOpen ? ' open' : '' ?>>
            <summary><span><?= e($g) ?></span><svg class="gnav-caret" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
            <div class="gnav-links">
            <?php foreach ($cells as $k => [$lbl, $href, $icon]): ?>
                <a href="<?= e($href) ?>"<?= $gnavActive($href) ? ' class="is-active" aria-current="page"' : '' ?>>
                    <span class="gnav-ico"><?= Engine::icon($icon, 20) ?></span><span class="gnav-label"><?= e($lbl) ?></span>
                </a>
            <?php endforeach; ?>
            </div>
        </details>
    <?php endforeach; ?>
    </nav>
</aside>

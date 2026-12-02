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

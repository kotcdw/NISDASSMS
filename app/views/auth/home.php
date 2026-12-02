<?php
/* Public landing page for guests: a full school homepage over the campus photo. */
$flashes = take_flashes();
$errFlash = array_values(array_filter($flashes, fn($f) => $f['type'] === 'error'));
$topFlash = array_values(array_filter($flashes, fn($f) => $f['type'] !== 'error'));
$signinOpen = !empty($openSignin) || $errFlash || old('email') !== '';
$notices = Notices::forLogin(8);
$addr  = trim((string) setting('school_address', ''));
$phone = trim((string) setting('school_phone', ''));
$email = trim((string) setting('school_email', ''));
$motto = setting('school_motto') ?: 'Learning, growing and playing together';
$ico = fn(string $d) => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(school_name()) ?> — Home</title>
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
<style>
/* Hero: only the school name, kept clearly legible over the photo */
.hp-hero-shade{background:linear-gradient(180deg,rgba(8,12,38,.6) 0%,rgba(8,12,38,.66) 50%,rgba(8,12,38,.85) 100%)}
.hp-hero-inner{position:relative;z-index:1}
.hp-hero-inner::before{content:"";position:absolute;inset:-45% -28%;z-index:-1;background:radial-gradient(ellipse at center,rgba(8,12,38,.7) 0%,rgba(8,12,38,.32) 48%,transparent 72%);filter:blur(12px);pointer-events:none}
.hp-hero h1{font-size:clamp(2rem,6.5vw,3.4rem);font-weight:800;color:#fff;text-shadow:0 2px 6px rgba(0,0,0,.85),0 0 48px rgba(0,0,0,.65)}
</style>
<?= favicon_tags() ?>
</head>
<body class="site">
<?php if ($topFlash): ?><div class="site-flash"><?php foreach ($topFlash as $f): ?><div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div><?php endforeach; ?></div><?php endif; ?>

<header class="hp-nav">
    <a class="hp-brand" href="#home">
        <img src="<?= e(app_logo_url()) ?>" alt="" class="hp-brand-logo">
        <span><?= e(school_name()) ?></span>
    </a>
    <nav class="hp-links" aria-label="Primary">
        <a href="#home">Home</a>
        <a href="#announcements">Announcements</a>
        <a href="#about">About</a>
        <a href="#programs">Programs</a>
        <a href="#admissions">Admissions</a>
    </nav>
    <div class="hp-nav-actions">
        <a class="hp-btn hp-btn-ghost" href="<?= e(url('login')) ?>" data-signin>Sign in</a>
        <a class="hp-btn hp-btn-solid" href="<?= e(url('apply')) ?>">Apply</a>
    </div>
</header>

<!-- HERO — keeps the campus photo cover -->
<section class="hp-hero" id="home"<?= bg_art_url() !== '' ? ' style="background-image:url(\'' . e(bg_art_url()) . '\')"' : '' ?>>
    <div class="hp-hero-shade" aria-hidden="true"></div>
    <div class="hp-hero-inner">
        <h1><?= e(school_name()) ?></h1>
    </div>
</section>

<!-- ANNOUNCEMENTS -->
<section class="hp-sec hp-notices" id="announcements">
    <div class="hp-wrap">
        <span class="hp-eyebrow">Announcements</span>
        <h2>Notices &amp; news from the school</h2>
        <?php if ($notices): ?>
        <div class="hp-notice-list">
            <?php foreach ($notices as $n): [$cat, $tone] = Notices::CATEGORIES[$n['category']] ?? ['Notice', 'info']; ?>
            <article class="hp-notice hp-notice-<?= e($tone) ?>">
                <div class="hp-notice-top">
                    <?= badge($cat, $tone) ?>
                    <time datetime="<?= e((string) $n['publish_at']) ?>"><?= e(date('j M Y', strtotime((string) $n['publish_at']))) ?></time>
                </div>
                <h3><?= e($n['title']) ?></h3>
                <?php if (trim((string) $n['body']) !== ''): ?><p><?= nl2br(e($n['body'])) ?></p><?php endif; ?>
                <?php if (!empty($n['attachment'])): ?><a class="hp-notice-file" href="<?= e(url('login/notices/' . $n['id'] . '/file')) ?>">&#8681; <?= e($n['attachment_name'] ?: 'Attachment') ?></a><?php endif; ?>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p class="hp-notice-empty">No announcements at the moment — please check back soon.</p>
        <?php endif; ?>
    </div>
</section>

<!-- ABOUT / WHY -->
<section class="hp-sec hp-about" id="about">
    <div class="hp-wrap">
        <span class="hp-eyebrow">Welcome</span>
        <h2>A caring place to learn, grow and play</h2>
        <p class="hp-lead">We nurture every learner academically, morally and spiritually — helping each child grow into a confident, responsible and God-fearing young person, from crèche through Junior High School.</p>
        <div class="hp-features">
            <div class="hp-feature">
                <span class="hp-feature-ico"><?= $ico('<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>') ?></span>
                <h3>Caring, qualified teachers</h3>
                <p>Trained, dedicated teachers who know every child by name and help them do their best.</p>
            </div>
            <div class="hp-feature">
                <span class="hp-feature-ico"><?= $ico('<path d="M12 2l3 7h7l-5.5 4 2 7L12 17l-6.5 5 2-7L2 9h7z"/>') ?></span>
                <h3>Values-based education</h3>
                <p>A Seventh-day Adventist education that builds strong character and good values.</p>
            </div>
            <div class="hp-feature">
                <span class="hp-feature-ico"><?= $ico('<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>') ?></span>
                <h3>Safe, nurturing campus</h3>
                <p>A secure, welcoming environment where children learn and play with confidence.</p>
            </div>
            <div class="hp-feature">
                <span class="hp-feature-ico"><?= $ico('<path d="M4 19V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14"/><path d="M8 7h8M8 11h8M8 15h5"/>') ?></span>
                <h3>Strong foundations</h3>
                <p>A solid academic grounding and thorough BECE preparation for every pupil.</p>
            </div>
        </div>
    </div>
</section>

<!-- PROGRAMS -->
<section class="hp-sec hp-programs" id="programs">
    <div class="hp-wrap">
        <span class="hp-eyebrow">Our programs</span>
        <h2>Education at every stage</h2>
        <div class="hp-cards">
            <article class="hp-card">
                <div class="hp-card-top hp-top-a"><?= $ico('<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>') ?></div>
                <h3>Early Years</h3>
                <p class="hp-card-sub">Crèche &amp; Kindergarten</p>
                <p>Play-based learning that builds early literacy, numeracy and social skills in a warm, caring setting.</p>
            </article>
            <article class="hp-card">
                <div class="hp-card-top hp-top-b"><?= $ico('<path d="M4 19V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14"/><path d="M8 7h8M8 11h8M8 15h5"/>') ?></div>
                <h3>Primary School</h3>
                <p class="hp-card-sub">Basic 1 – 6</p>
                <p>A broad curriculum — English, Maths, Science, ICT and more — building confident, well-rounded learners.</p>
            </article>
            <article class="hp-card">
                <div class="hp-card-top hp-top-c"><?= $ico('<path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>') ?></div>
                <h3>Junior High</h3>
                <p class="hp-card-sub">JHS 1 – 3</p>
                <p>Focused teaching and thorough BECE preparation that sets students up for senior high and beyond.</p>
            </article>
        </div>
    </div>
</section>

<!-- ADMISSIONS -->
<section class="hp-sec hp-admissions" id="admissions">
    <div class="hp-wrap">
        <span class="hp-eyebrow hp-eyebrow-light">Admissions</span>
        <h2>Joining is simple</h2>
        <div class="hp-steps">
            <div class="hp-step"><span class="hp-step-no">1</span><div><h3>Apply online</h3><p>Fill in the admission form with your child's and guardian's details.</p></div></div>
            <div class="hp-step"><span class="hp-step-no">2</span><div><h3>We review</h3><p>The school reviews your application and may invite you for a short screening.</p></div></div>
            <div class="hp-step"><span class="hp-step-no">3</span><div><h3>Offer &amp; enrol</h3><p>Accept your place, complete enrolment and get ready to start.</p></div></div>
        </div>
        <div class="hp-cta">
            <a class="hp-btn hp-btn-primary" href="<?= e(url('apply')) ?>">Start your application</a>
            <a class="hp-btn hp-btn-outline-dark" href="<?= e(url('login')) ?>" data-signin>Parent / staff sign in</a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="hp-foot" id="contact">
    <div class="hp-wrap hp-foot-grid">
        <div class="hp-foot-brand">
            <div class="hp-foot-brandrow">
                <img src="<?= e(app_logo_url()) ?>" alt="" class="hp-brand-logo">
                <strong><?= e(school_name()) ?></strong>
            </div>
            <p><?= e($motto) ?></p>
        </div>
        <div class="hp-foot-col">
            <h4>Explore</h4>
            <a href="#about">About</a>
            <a href="#programs">Programs</a>
            <a href="#admissions">Admissions</a>
            <a href="<?= e(url('login')) ?>" data-signin>Sign in</a>
            <a href="<?= e(url('privacy')) ?>">Privacy notice</a>
        </div>
        <div class="hp-foot-col">
            <h4>Contact</h4>
            <?php if ($addr !== ''): ?><p><?= e($addr) ?></p><?php endif; ?>
            <?php if ($phone !== ''): ?><p><a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><?= e($phone) ?></a></p><?php endif; ?>
            <?php if ($email !== ''): ?><p><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p><?php endif; ?>
            <p class="hp-hours">Office: Mon – Fri, 7:00 AM – 4:00 PM</p>
        </div>
    </div>
    <div class="hp-foot-bar">&copy; <?= date('Y') ?> <?= e(school_name()) ?>. All rights reserved.</div>
</footer>

<div class="signin-overlay<?= $signinOpen ? ' is-open' : '' ?>" data-signin-overlay></div>
<aside class="signin-drawer<?= $signinOpen ? ' is-open' : '' ?>" id="signin" aria-label="Sign in" role="dialog" aria-modal="true">
    <div class="signin-head">
        <img src="<?= e(app_logo_url()) ?>" alt="" class="signin-logo">
        <strong>Sign in</strong>
        <button type="button" class="signin-close" data-signin-close aria-label="Close sign in">&times;</button>
    </div>
    <?php foreach ($errFlash as $f): ?><div class="alert alert-error"><?= e($f['message']) ?></div><?php endforeach; ?>
    <form method="post" action="<?= e(url('login')) ?>" class="form signin-form">
        <?= csrf_field() ?>
        <label>Email, phone number or admission no. <input type="text" name="email" required autocomplete="username" value="<?= e(old('email')) ?>"></label>
        <label>Password <input type="password" name="password" required autocomplete="current-password"></label>
        <button class="btn btn-primary" type="submit" style="width:100%;justify-content:center">Sign in</button>
    </form>
    <p class="signin-foot">New here? <a href="<?= e(url('apply')) ?>">Apply for admission</a></p>
</aside>

<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>

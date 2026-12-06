<?php
declare(strict_types=1);

$pageTitle = 'J Services | IT Services & Outsourcing';
$pageDescription = 'J Services delivers managed IT, software delivery, cloud support, and outsourcing teams that scale with your business.';
$bodyClass = 'page-home';

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-atmosphere" aria-hidden="true"></div>
    <div class="container hero-content">
        <p class="brand-signal"><?= e(SITE_NAME) ?></p>
        <h1>Technology that keeps your business moving</h1>
        <p class="hero-lead">
            We provide IT services and outsourcing partnerships that reduce complexity, accelerate delivery, and keep operations steady.
        </p>
        <div class="hero-actions">
            <a class="btn" href="<?= e(page_url('services.php')) ?>">Explore services</a>
            <a class="btn btn-ghost" href="<?= e(page_url('contact.php')) ?>">Talk to us</a>
        </div>
    </div>
</section>

<section class="section intro-section">
    <div class="container intro-grid">
        <div>
            <h2>Built for teams that need dependable delivery</h2>
            <p>
                From day-to-day infrastructure care to dedicated outsourcing squads,
                <?= e(SITE_NAME) ?> helps you ship work without stretching your internal team thin.
            </p>
        </div>
        <ul class="stat-list" aria-label="Highlights">
            <li>
                <strong>IT operations</strong>
                <span>Monitoring, support, and platform reliability</span>
            </li>
            <li>
                <strong>Product delivery</strong>
                <span>Engineering capacity aligned to your roadmap</span>
            </li>
            <li>
                <strong>Flexible teams</strong>
                <span>Outsourcing models that scale with demand</span>
            </li>
        </ul>
    </div>
</section>

<section class="section section-muted">
    <div class="container">
        <div class="section-heading">
            <h2>What we take off your plate</h2>
            <p>Clear service lines. Practical outcomes. No fluff.</p>
        </div>
        <div class="service-rows">
            <article>
                <h3>Managed IT</h3>
                <p>Endpoint care, network health, and responsive support so your people stay productive.</p>
            </article>
            <article>
                <h3>Software &amp; platforms</h3>
                <p>Custom development, integrations, and maintenance for systems that matter to revenue.</p>
            </article>
            <article>
                <h3>Outsourcing teams</h3>
                <p>Dedicated specialists who plug into your process and deliver against agreed milestones.</p>
            </article>
        </div>
        <p class="section-cta">
            <a class="text-link" href="<?= e(page_url('services.php')) ?>">See the full services list</a>
        </p>
    </div>
</section>

<section class="section cta-band">
    <div class="container cta-band-inner">
        <div>
            <h2>Need a partner who can start this quarter?</h2>
            <p>Tell us what you need to stabilize or scale — we will respond with a clear next step.</p>
        </div>
        <a class="btn" href="<?= e(page_url('contact.php')) ?>">Request a consultation</a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

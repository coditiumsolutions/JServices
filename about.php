<?php
declare(strict_types=1);

$pageTitle = 'About | J Services';
$pageDescription = 'Learn how J Services partners with businesses on IT services and outsourcing delivery.';
$bodyClass = 'page-about';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <p class="eyebrow">About</p>
        <h1>A practical partner for technology work that has to land</h1>
        <p class="page-lead">
            <?= e(SITE_NAME) ?> exists to give growing organizations dependable IT execution —
            without the noise of oversized process or vague retainers.
        </p>
    </div>
</section>

<section class="section">
    <div class="container about-story">
        <div>
            <h2>Our approach</h2>
            <p>
                We start with the outcome you need this quarter, then assemble the right mix of
                managed services and outsourcing capacity. Communication stays direct.
                Progress stays measurable.
            </p>
            <p>
                Whether you need steadier operations, faster product delivery, or a blended team,
                we treat your systems and timelines as production-critical from day one.
            </p>
        </div>
        <aside class="about-aside">
            <h2>What clients value</h2>
            <ul>
                <li>Clear ownership and response expectations</li>
                <li>Engineers who can join existing workflows</li>
                <li>Honest scoping before work begins</li>
                <li>Documentation that the next person can use</li>
            </ul>
        </aside>
    </div>
</section>

<section class="section section-muted">
    <div class="container principles">
        <div class="section-heading">
            <h2>Operating principles</h2>
            <p>The standards we hold ourselves to on every engagement.</p>
        </div>
        <div class="principle-rows">
            <article>
                <h3>Clarity over jargon</h3>
                <p>Plans, risks, and trade-offs are stated in plain language so decisions stay fast.</p>
            </article>
            <article>
                <h3>Delivery you can inspect</h3>
                <p>Work lands in reviewable increments instead of long black-box phases.</p>
            </article>
            <article>
                <h3>Partnership, not dependency</h3>
                <p>We strengthen your team’s capability while covering the gaps you ask us to own.</p>
            </article>
        </div>
    </div>
</section>

<section class="section cta-band">
    <div class="container cta-band-inner">
        <div>
            <h2>Ready to see if we are a fit?</h2>
            <p>Introduce your stack, your timeline, and the pressure point — we will take it from there.</p>
        </div>
        <a class="btn" href="<?= e(page_url('contact.php')) ?>">Contact <?= e(SITE_NAME) ?></a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

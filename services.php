<?php
declare(strict_types=1);

$pageTitle = 'Services | J Services';
$pageDescription = 'Explore J Services offerings: managed IT, custom software, cloud support, and flexible outsourcing teams.';
$bodyClass = 'page-services';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Services</p>
        <h1>IT services and outsourcing built around outcomes</h1>
        <p class="page-lead">
            Choose the engagement that matches your gap — operations support, delivery capacity, or a blended partnership.
        </p>
    </div>
</section>

<section class="section">
    <div class="container services-list">
        <article class="service-block">
            <h2>Managed IT &amp; support</h2>
            <p>
                Keep infrastructure stable while your team focuses on the work that grows the business.
                We cover monitoring, triage, patching discipline, and practical documentation.
            </p>
            <ul>
                <li>Help desk and escalation paths</li>
                <li>Device and identity hygiene</li>
                <li>Uptime-minded infrastructure care</li>
            </ul>
        </article>

        <article class="service-block">
            <h2>Custom software delivery</h2>
            <p>
                Extend or rebuild the systems your customers and staff rely on — with clear milestones
                and maintainable code, not throwaway prototypes.
            </p>
            <ul>
                <li>Web applications and internal tools</li>
                <li>API and third-party integrations</li>
                <li>Ongoing enhancement and support</li>
            </ul>
        </article>

        <article class="service-block">
            <h2>Cloud &amp; platform operations</h2>
            <p>
                Stabilize hosting, environments, and release flow so deployments are predictable
                and recovery plans are real.
            </p>
            <ul>
                <li>Environment setup and hardening basics</li>
                <li>Backup and recovery readiness</li>
                <li>Performance and cost visibility</li>
            </ul>
        </article>

        <article class="service-block">
            <h2>IT outsourcing &amp; staffing</h2>
            <p>
                Add dedicated capacity without the overhead of a full hiring cycle.
                Teams embed into your process and report against agreed deliverables.
            </p>
            <ul>
                <li>Dedicated developers and analysts</li>
                <li>QA and support coverage</li>
                <li>Short-term surge or long-term partnership models</li>
            </ul>
        </article>
    </div>
</section>

<section class="section section-muted">
    <div class="container process-grid">
        <div class="section-heading">
            <h2>How engagements typically run</h2>
            <p>A simple path from conversation to delivery.</p>
        </div>
        <ol class="process-steps">
            <li>
                <strong>Discover</strong>
                <span>We clarify goals, constraints, and success measures.</span>
            </li>
            <li>
                <strong>Propose</strong>
                <span>You get a scoped plan, timeline, and ownership model.</span>
            </li>
            <li>
                <strong>Deliver</strong>
                <span>Work ships in visible increments with regular check-ins.</span>
            </li>
            <li>
                <strong>Improve</strong>
                <span>We refine support and capacity as your needs change.</span>
            </li>
        </ol>
    </div>
</section>

<section class="section cta-band">
    <div class="container cta-band-inner">
        <div>
            <h2>Not sure which model fits?</h2>
            <p>Share your current bottleneck and we will recommend a practical starting point.</p>
        </div>
        <a class="btn" href="<?= e(page_url('contact.php')) ?>">Get a quote</a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

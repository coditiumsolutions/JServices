<?php
declare(strict_types=1);

$pageTitle = 'Contact | J Services';
$pageDescription = 'Contact J Services for IT services, outsourcing partnerships, and project quotes.';
$bodyClass = 'page-contact';

require __DIR__ . '/includes/header.php';

$flash = flash_get('contact');
$old = $_SESSION['contact_old'] ?? [];
$errors = $_SESSION['contact_errors'] ?? [];
unset($_SESSION['contact_old'], $_SESSION['contact_errors']);
?>

<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Contact</p>
        <h1>Tell us what you need to move forward</h1>
        <p class="page-lead">
            Share a short brief. We will follow up with next steps for services or outsourcing support.
        </p>
    </div>
</section>

<section class="section">
    <div class="container contact-layout">
        <div class="contact-intro">
            <h2>Start a conversation</h2>
            <p>
                Prefer email? Reach us at
                <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
                or call <a href="tel:<?= e(SITE_PHONE_TEL) ?>"><?= e(SITE_PHONE) ?></a>.
            </p>
            <ul class="contact-points">
                <li>Managed IT and support</li>
                <li>Software and platform work</li>
                <li>Dedicated outsourcing teams</li>
            </ul>
        </div>

        <div class="contact-form-wrap">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" role="status">
                    <?= e($flash['text']) ?>
                </div>
            <?php endif; ?>

            <form class="contact-form" action="<?= e(page_url('process-contact.php')) ?>" method="post" novalidate>
                <div class="form-row">
                    <label for="name">Full name</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        autocomplete="name"
                        required
                        value="<?= e($old['name'] ?? '') ?>"
                        aria-invalid="<?= isset($errors['name']) ? 'true' : 'false' ?>"
                    >
                    <?php if (isset($errors['name'])): ?>
                        <p class="field-error"><?= e($errors['name']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-row">
                    <label for="email">Work email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        required
                        value="<?= e($old['email'] ?? '') ?>"
                        aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>"
                    >
                    <?php if (isset($errors['email'])): ?>
                        <p class="field-error"><?= e($errors['email']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-row">
                    <label for="company">Company</label>
                    <input
                        id="company"
                        name="company"
                        type="text"
                        autocomplete="organization"
                        value="<?= e($old['company'] ?? '') ?>"
                        aria-invalid="<?= isset($errors['company']) ? 'true' : 'false' ?>"
                    >
                    <?php if (isset($errors['company'])): ?>
                        <p class="field-error"><?= e($errors['company']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-row">
                    <label for="message">How can we help?</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        required
                        aria-invalid="<?= isset($errors['message']) ? 'true' : 'false' ?>"
                    ><?= e($old['message'] ?? '') ?></textarea>
                    <?php if (isset($errors['message'])): ?>
                        <p class="field-error"><?= e($errors['message']) ?></p>
                    <?php endif; ?>
                </div>

                <button class="btn" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

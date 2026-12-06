<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? SITE_NAME;
$pageDescription = $pageDescription ?? 'J Services delivers reliable IT services and outsourcing partnerships for growing businesses.';
$bodyClass = $bodyClass ?? '';
$loggedInUser = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,500;8..60,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/style.css')) ?>">
</head>
<body class="<?= e($bodyClass) ?>">
    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header">
        <div class="top-bar">
            <div class="container top-bar-inner">
                <a class="top-bar-link" href="tel:<?= e(SITE_PHONE_TEL) ?>">
                    <span class="top-bar-label">Mob No:</span>
                    <span><?= e(SITE_PHONE) ?></span>
                </a>
                <a class="top-bar-link" href="mailto:<?= e(SITE_EMAIL) ?>">
                    <span class="top-bar-label">Email:</span>
                    <span><?= e(SITE_EMAIL) ?></span>
                </a>
                <span class="top-bar-sep" aria-hidden="true"></span>
                <?php if ($loggedInUser): ?>
                    <a class="top-bar-link top-bar-auth" href="<?= e(page_url('dashboard.php')) ?>">Dashboard</a>
                    <a class="top-bar-link top-bar-auth" href="<?= e(page_url('logout.php')) ?>">Logout</a>
                <?php else: ?>
                    <a class="top-bar-link top-bar-auth" href="<?= e(page_url('login.php')) ?>">Login</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="container header-inner">
            <a class="brand" href="<?= e(page_url('index.php')) ?>">
                <span class="brand-mark" aria-hidden="true">J</span>
                <span class="brand-text">
                    <strong><?= e(SITE_NAME) ?></strong>
                    <span><?= e(SITE_TAGLINE) ?></span>
                </span>
            </a>

            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Toggle navigation">
                <span></span>
                <span></span>
            </button>

            <nav id="site-nav" class="site-nav" aria-label="Primary">
                <ul>
                    <?php foreach ($navItems as $href => $label): ?>
                        <li>
                            <a
                                href="<?= e(page_url($href)) ?>"
                                class="<?= $currentPage === $href ? 'is-active' : '' ?>"
                                <?= $currentPage === $href ? 'aria-current="page"' : '' ?>
                            >
                                <?= e($label) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a class="btn btn-small header-cta" href="<?= e(page_url('contact.php')) ?>">Get a quote</a>
            </nav>
        </div>
    </header>

    <main id="main">

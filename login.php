<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: ' . page_url('dashboard.php'));
    exit;
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$flash = flash_get('login');
$oldEmail = $_SESSION['login_old_email'] ?? '';
unset($_SESSION['login_old_email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <title>Login | JServices</title>
    <meta name="description" content="Sign in to JServices — IT services and outsourcing for growing businesses.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/login.css')) ?>?v=<?= filemtime(__DIR__ . '/assets/css/login.css') ?>">
</head>
<body class="page-login">
    <div class="login-shell">
        <section class="brand-pane" aria-label="JServices introduction">
            <div class="brand-hero">
                <div class="brand-mark-block">
                    <p class="brand-coditium">CODITIUM</p>
                    <p class="brand-pos" aria-label="JServices">JServices</p>
                </div>

                <div class="brand-message">
                    <hr class="brand-divider" aria-hidden="true">
                    <h1 class="brand-headline">A Complete IT Solution</h1>
                    <p class="brand-copy">
                        Manage your entire business with one powerful partner for IT Services, Outsourcing, Cloud Support, Software Delivery, and much more.
                    </p>
                </div>
            </div>
        </section>

        <section class="auth-pane" aria-label="Sign in">
            <div class="login-panel">
                <div class="login-card">
                    <div class="login-card-header">
                        <h2>Welcome Back</h2>
                        <p class="subtitle">Sign in to manage your business.</p>
                    </div>

                    <?php if ($flash): ?>
                        <div class="alert alert-<?= e($flash['type']) ?>" role="status">
                            <?= e($flash['text']) ?>
                        </div>
                    <?php endif; ?>

                    <form class="login-form" action="<?= e(page_url('process-login.php')) ?>" method="post" novalidate>
                        <div class="form-row">
                            <label for="email">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="username"
                                required
                                autofocus
                                value="<?= e($oldEmail !== '' ? $oldEmail : 'admin@jservices.com') ?>"
                            >
                        </div>

                        <div class="form-row">
                            <label for="password">Password</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                required
                            >
                        </div>

                        <p class="auth-hint">Demo login: <strong>admin@jservices.com</strong> / <strong>admin123</strong></p>

                        <button class="btn-login" type="submit">Login</button>
                    </form>
                </div>

                <p class="auth-footer">
                    <a href="<?= e(page_url('index.php')) ?>">Back to website</a>
                </p>
            </div>
        </section>
    </div>
</body>
</html>

<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$user = current_user();
$pageTitle = 'Dashboard | J Services';
$pageDescription = 'J Services account dashboard.';
$bodyClass = 'page-dashboard';

require __DIR__ . '/includes/header.php';

$flash = flash_get('dashboard');
?>

<section class="page-hero">
    <div class="container">
        <p class="eyebrow">Dashboard</p>
        <h1>Hello, <?= e($user['name'] ?? 'User') ?></h1>
        <p class="page-lead">You are signed in to the J Services account area.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>" role="status">
                <?= e($flash['text']) ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-panel">
            <h2>Account details</h2>
            <ul class="dashboard-meta">
                <li><strong>Name</strong> <span><?= e($user['name'] ?? '') ?></span></li>
                <li><strong>Email</strong> <span><?= e($user['email'] ?? '') ?></span></li>
                <li><strong>Role</strong> <span><?= e($user['role'] ?? '') ?></span></li>
            </ul>
            <p>
                <a class="btn" href="<?= e(page_url('logout.php')) ?>">Logout</a>
            </p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

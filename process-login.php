<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . page_url('login.php'));
    exit;
}

$email = strtolower(trim((string) ($_POST['email'] ?? '')));
$password = (string) ($_POST['password'] ?? '');

$_SESSION['login_old_email'] = $email;

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    flash_set('login', 'error', 'Enter a valid email and password.');
    header('Location: ' . page_url('login.php'));
    exit;
}

try {
    $user = find_user_by_email($email);
} catch (Throwable $e) {
    flash_set('login', 'error', 'Unable to connect to the database. Make sure MySQL is running.');
    header('Location: ' . page_url('login.php'));
    exit;
}

if (
    !$user
    || !(int) $user['is_active']
    || !password_verify($password, (string) $user['password'])
) {
    flash_set('login', 'error', 'Invalid email or password.');
    header('Location: ' . page_url('login.php'));
    exit;
}

unset($_SESSION['login_old_email']);
login_user($user);
flash_set('dashboard', 'success', 'Welcome back, ' . $user['name'] . '.');
header('Location: ' . page_url('dashboard.php'));
exit;

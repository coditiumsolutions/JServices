<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . page_url('contact.php'));
    exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$company = trim((string) ($_POST['company'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

$old = [
    'name' => $name,
    'email' => $email,
    'company' => $company,
    'message' => $message,
];

$errors = [];

if ($name === '' || mb_strlen($name) < 2) {
    $errors['name'] = 'Please enter your full name.';
} elseif (mb_strlen($name) > 120) {
    $errors['name'] = 'Name is too long.';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
} elseif (mb_strlen($email) > 180) {
    $errors['email'] = 'Email is too long.';
}

if ($company !== '' && mb_strlen($company) > 160) {
    $errors['company'] = 'Company name is too long.';
}

if ($message === '' || mb_strlen($message) < 10) {
    $errors['message'] = 'Please share a bit more detail (at least 10 characters).';
} elseif (mb_strlen($message) > 5000) {
    $errors['message'] = 'Message is too long.';
}

if ($errors !== []) {
    $_SESSION['contact_old'] = $old;
    $_SESSION['contact_errors'] = $errors;
    flash_set('contact', 'error', 'Please fix the highlighted fields and try again.');
    header('Location: ' . page_url('contact.php'));
    exit;
}

$submittedAt = date('c');

$logDir = __DIR__ . '/storage';
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

$logEntry = sprintf(
    "[%s]\nName: %s\nEmail: %s\nCompany: %s\nMessage:\n%s\n%s\n",
    $submittedAt,
    $name,
    $email,
    $company !== '' ? $company : 'Not provided',
    $message,
    str_repeat('-', 40)
);

file_put_contents($logDir . '/contact-submissions.log', $logEntry, FILE_APPEND | LOCK_EX);

$mailSubject = 'New inquiry from ' . $name . ' via ' . SITE_NAME;
$mailBody = "Name: {$name}\nEmail: {$email}\nCompany: " . ($company !== '' ? $company : 'Not provided') . "\n\nMessage:\n{$message}\n";
$mailHeaders = [
    'From: ' . SITE_EMAIL,
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
];

@mail(SITE_EMAIL, $mailSubject, $mailBody, implode("\r\n", $mailHeaders));

unset($_SESSION['contact_old'], $_SESSION['contact_errors']);
flash_set('contact', 'success', 'Thanks — your message was received. We will get back to you soon.');
header('Location: ' . page_url('contact.php'));
exit;

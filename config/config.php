<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'J Services');
define('SITE_TAGLINE', 'IT Services & Outsourcing');
define('SITE_EMAIL', 'jservices@gmail.com');
define('SITE_PHONE', '03005556666');
define('SITE_PHONE_TEL', '03005556666');
define('SITE_ADDRESS', 'Serving clients worldwide');

$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$basePath = rtrim($scriptName === '/' ? '' : $scriptName, '/');
if (str_ends_with($basePath, '/config') || str_ends_with($basePath, '/includes')) {
    $basePath = dirname($basePath);
}
define('BASE_URL', $basePath === '/' || $basePath === '.' ? '' : $basePath);

$navItems = [
    'index.php'    => 'Home',
    'services.php' => 'Services',
    'about.php'    => 'About',
    'contact.php'  => 'Contact',
];

$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');

function asset_url(string $path): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function page_url(string $page): string
{
    return BASE_URL . '/' . ltrim($page, '/');
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function flash_get(string $key): ?array
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }
    $message = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $message;
}

function flash_set(string $key, string $type, string $text): void
{
    $_SESSION['flash'][$key] = [
        'type' => $type,
        'text' => $text,
    ];
}

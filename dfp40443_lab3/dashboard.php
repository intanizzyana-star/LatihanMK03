<?php
declare(strict_types=1);

use function Dfp40443\csrf_token;
use function Dfp40443\h;

require_once __DIR__ . '/session_guard.php';
$user = require_auth();

$requestedName = $_GET['user'] ?? null;
$displayName = is_string($requestedName) && trim($requestedName) !== ''
    ? $requestedName
    : $user['name'];

$previousVisit = $_COOKIE['last_visit'] ?? null;
$previousVisitTimestamp = is_string($previousVisit)
    ? filter_var($previousVisit, FILTER_VALIDATE_INT)
    : false;
$now = time();
$isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

setcookie('last_visit', (string) $now, [
    'expires' => $now + 31536000,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
?>
<?php $pageTitle = 'Dashboard'; require __DIR__ . '/header.php'; ?>
<main>
    <div>
        <h1>Dashboard</h1>
        <p>Welcome, <?= h($displayName) ?>.</p>
        <?php if (is_int($previousVisitTimestamp)): ?>
            <p>Last visit: <?= h(date('Y-m-d H:i:s', $previousVisitTimestamp)) ?></p>
        <?php endif; ?>
        <form method="post" action="logout.php">
            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
            <button type="submit">Log out</button>
        </form>
    </div>
<?php require __DIR__ . '/footer.php'; ?>

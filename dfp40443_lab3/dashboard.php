<?php
declare(strict_types=1);

use function Dfp40443\csrf_token;
use function Dfp40443\h;

require_once __DIR__ . '/session_guard.php';
$user = require_auth();
?>
<?php $pageTitle = 'Dashboard'; require __DIR__ . '/header.php'; ?>
<main>
    <h1>Dashboard</h1>
    <p>Welcome, <?= h($user['name']) ?>.</p>
    <form method="post" action="logout.php">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <button type="submit">Log out</button>
    </form>
<?php require __DIR__ . '/footer.php'; ?>

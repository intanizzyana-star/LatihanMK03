<?php
declare(strict_types=1);

use function Dfp40443\alert;
use function Dfp40443\csrf_token;
use function Dfp40443\h;

require_once __DIR__ . '/session_guard.php';

if (current_user() !== null) {
    header('Location: dashboard.php');
    exit;
}
?>
<?php $pageTitle = 'Sign in'; require __DIR__ . '/header.php'; ?>
<main>
    <h1>Sign in</h1>
    <?php if (isset($_GET['timeout'])): ?>
        <?= alert('Your session expired. Please sign in again.', 'warning') ?>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <?= alert('Invalid email or password.', 'danger') ?>
    <?php endif; ?>
    <form method="post" action="login_action.php">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="username" required>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button type="submit">Sign in</button>
    </form>
<?php require __DIR__ . '/footer.php'; ?>

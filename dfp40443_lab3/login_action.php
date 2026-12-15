<?php
declare(strict_types=1);

use function Dfp40443\load_users;
use function Dfp40443\valid_csrf_token;

require_once __DIR__ . '/session_guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method Not Allowed');
}

if (!valid_csrf_token()) {
    http_response_code(400);
    exit('Your form has expired. Return to the login page and try again.');
}

$email = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$users = load_users();
$user = $users[$email] ?? null;

if ($user === null || !password_verify($password, $user['hash'])) {
    header('Location: login.php?error=1');
    exit;
}

session_regenerate_id(true);
$_SESSION['user_email'] = $email;
$_SESSION['last_activity'] = time();
unset($_SESSION['csrf_token']);

header('Location: dashboard.php');
exit;

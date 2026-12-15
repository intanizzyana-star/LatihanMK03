<?php
declare(strict_types=1);

use function Dfp40443\end_session;
use function Dfp40443\load_users;

require_once __DIR__ . '/helpers.php';

const TIMEOUT = 900;

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * @return array{name: string, hash: string}|null
 */
function current_user(): ?array
{
    $email = $_SESSION['user_email'] ?? null;
    if (!is_string($email)) {
        return null;
    }

    $lastActivity = $_SESSION['last_activity'] ?? 0;
    if (!is_int($lastActivity) || time() - $lastActivity > TIMEOUT) {
        end_session();
        return null;
    }

    $users = load_users();
    if (!isset($users[$email])) {
        end_session();
        return null;
    }

    $_SESSION['last_activity'] = time();
    return $users[$email];
}

/**
 * @return array{name: string, hash: string}
 */
function require_auth(): array
{
    $wasTimedOut = isset($_SESSION['user_email'])
        && (!isset($_SESSION['last_activity'])
            || time() - (int) $_SESSION['last_activity'] > TIMEOUT);
    $user = current_user();

    if ($user === null) {
        $destination = $wasTimedOut ? 'login.php?timeout=1' : 'login.php';
        header('Location: ' . $destination);
        exit;
    }

    return $user;
}

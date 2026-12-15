<?php
declare(strict_types=1);

namespace Dfp40443;

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function alert(string $message, string $type = 'info'): string
{
    $validTypes = ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'light', 'dark'];
    if (!in_array($type, $validTypes, true)) {
        throw new \InvalidArgumentException('Invalid alert type.');
    }

    return '<div class="alert alert-' . $type . '" role="alert">'
        . h($message)
        . '</div>';
}

/**
 * @return array<string, array{name: string, hash: string}>
 */
function load_users(): array
{
    $users = require __DIR__ . '/users.php';
    if (!is_array($users)) {
        throw new \UnexpectedValueException('The users file must return an array.');
    }

    return $users;
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function valid_csrf_token(): bool
{
    $submittedToken = $_POST['csrf_token'] ?? null;
    return is_string($submittedToken)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $submittedToken);
}

function end_session(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'],
        ]);
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

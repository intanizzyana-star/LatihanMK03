<?php
declare(strict_types=1);

require_once __DIR__ . '/session_guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method Not Allowed');
}

if (!valid_csrf_token()) {
    http_response_code(400);
    exit('Invalid form token. Return to the dashboard and try again.');
}

end_session();
header('Location: login.php');
exit;

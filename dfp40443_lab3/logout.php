<?php
declare(strict_types=1);

use function Dfp40443\end_session;
use function Dfp40443\valid_csrf_token;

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

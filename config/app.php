<?php

declare(strict_types=1);

define('APP_NAME', 'GYMFIT');
define('APP_URL', 'http://localhost:8000');
define('APP_ENV', 'development');
define('LOG_PATH', __DIR__ . '/../storage/logs/app.log');

error_reporting(APP_ENV === 'development' ? E_ALL : 0);
ini_set('log_errors', '1');
ini_set('error_log', LOG_PATH);

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'domain'   => '',
    'secure'   => false,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['_csrf_token'])) {
    $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
}

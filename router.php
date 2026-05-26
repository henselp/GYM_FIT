<?php
/**
 * Router para el servidor embebido de PHP
 * Uso: php -S localhost:8000 -t public public/router.php
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Si el archivo existe en public/, servirlo directamente
if ($uri !== '/' && file_exists(__DIR__ . '/public' . $uri)) {
    return false;
}

// Enrutar todo al front controller
require __DIR__ . '/public/index.php';

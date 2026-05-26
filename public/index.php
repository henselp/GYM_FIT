<?php

declare(strict_types=1);

// Servir archivos estáticos directamente
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$basePath = '/gymfit/public';

if (str_starts_with($uri, $basePath)) {
    $uri = substr($uri, strlen($basePath));
}

if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    $ext = pathinfo($uri, PATHINFO_EXTENSION);
    $mimeTypes = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2',
    ];

    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
    }

    readfile(__DIR__ . $uri);
    exit;
}

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/helpers.php';

spl_autoload_register(function (string $class): void {
    $paths = [
        __DIR__ . '/../app/controllers/' . $class . '.php',
        __DIR__ . '/../app/models/' . $class . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

if ($uri === '/') {
    $uri = '/';
}

$uri = rtrim($uri, '/') ?: '/';

$routes = require __DIR__ . '/../routes/web.php';

$matched = false;

foreach ($routes as $pattern => $handler) {
    $regex = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $pattern);
    $regex = '#^' . $regex . '$#';

    if (preg_match($regex, $uri, $matches)) {
        $matched = true;

        [$controllerName, $methodName] = $handler;

        if (!class_exists($controllerName)) {
            http_response_code(500);
            echo "Controller not found: {$controllerName}";
            exit;
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $methodName)) {
            http_response_code(500);
            echo "Method not found: {$controllerName}::{$methodName}";
            exit;
        }

        $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

        try {
            $controller->$methodName(...$params);
        } catch (PDOException $e) {
            logger('PDO Error: ' . $e->getMessage(), 'ERROR');
            http_response_code(500);

            if (expects_json()) {
                json_response(['ok' => false, 'error' => 'Error interno del servidor'], 500);
            }

            echo 'Error interno del servidor';
        } catch (Exception $e) {
            logger('Error: ' . $e->getMessage(), 'ERROR');
            http_response_code(500);

            if (expects_json()) {
                json_response(['ok' => false, 'error' => 'Error interno del servidor'], 500);
            }

            echo 'Error interno del servidor';
        }

        break;
    }
}

if (!$matched) {
    http_response_code(404);

    if (expects_json()) {
        json_response(['ok' => false, 'error' => 'Ruta no encontrada'], 404);
    }

    echo '404 - Página no encontrada';
}

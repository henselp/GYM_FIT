<?php

declare(strict_types=1);

function json_response(mixed $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    exit;
}

function json_input(): array
{
    $raw = file_get_contents('php://input');

    if (!$raw) {
        return $_POST;
    }

    $data = json_decode($raw, true);

    return is_array($data) ? $data : [];
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function expects_json(): bool
{
    $uri  = $_SERVER['REQUEST_URI'] ?? '';
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';

    if (str_starts_with($uri, '/api/')) {
        return true;
    }

    return str_contains($accept, 'application/json');
}

function require_auth(?string $rol = null): array
{
    $u = current_user();

    if (!$u) {
        if (expects_json()) {
            json_response(['ok' => false, 'error' => 'No autenticado'], 401);
        }

        redirect('/login');
    }

    if ($rol && $u['rol'] !== $rol) {
        if (expects_json()) {
            json_response(['ok' => false, 'error' => 'Acceso denegado'], 403);
        }

        $redirectMap = ['entrenador' => '/entrenador', 'cliente' => '/cliente'];

        redirect($redirectMap[$u['rol']] ?? '/');
    }

    return $u;
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function view(string $path, array $data = []): void
{
    extract($data);

    $viewFile = __DIR__ . '/../app/views/' . $path . '.php';

    if (!file_exists($viewFile)) {
        throw new RuntimeException("View not found: {$path}");
    }

    require $viewFile;
}

function view_public(string $path, array $data = []): void
{
    $data['bodyClass'] ??= '';
    view('layouts/header', $data);
    require __DIR__ . '/../app/views/' . $path . '.php';
    view('layouts/footer', $data);
}

function view_dashboard(string $path, array $data = []): void
{
    $data['bodyClass'] ??= 'app-bg';
    view('layouts/header', $data);
    require __DIR__ . '/../app/views/' . $path . '.php';
    view('layouts/footer', $data);
}

function csrf_token(): string
{
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . csrf_token() . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_csrf_token'] ?? '';

    if ($token === '' || !hash_equals($_SESSION['_csrf_token'], $token)) {
        if (str_starts_with($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            json_response(['ok' => false, 'error' => 'CSRF token inválido'], 419);
        }

        http_response_code(419);
        echo 'CSRF token inválido';
        exit;
    }
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function error(string $key): string
{
    return $_SESSION['_errors'][$key] ?? '';
}

function has_error(string $key): bool
{
    return isset($_SESSION['_errors'][$key]);
}

function flash(string $key, ?string $value = null): ?string
{
    if ($value !== null) {
        $_SESSION['_flash'][$key] = $value;
        return null;
    }

    $v = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $v;
}

function esc(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function old_json(string $key, mixed $default = null): mixed
{
    return $_SESSION['_old_json'][$key] ?? $default;
}

function logger(string $message, string $level = 'INFO'): void
{
    $log = sprintf("[%s] [%s] %s", date('Y-m-d H:i:s'), $level, $message);

    error_log($log);
}

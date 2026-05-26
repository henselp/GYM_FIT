<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/helpers.php';

class AuthController
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            view_public('auth/login', ['title' => 'Iniciar sesión - GYMFIT']);
            return;
        }

        $in    = json_input();
        $email = trim($in['email'] ?? '');
        $pass  = (string) ($in['password'] ?? '');
        $rol   = $in['rol'] ?? null;

        if ($email === '' || $pass === '') {
            json_response(['ok' => false, 'error' => 'Email y contraseña son obligatorios'], 400);
        }

        $user = User::findByEmail($email);

        if (!$user) {
            json_response(['ok' => false, 'error' => 'Credenciales inválidas'], 401);
        }

        if (!User::verifyPassword($user['id'], $pass)) {
            json_response(['ok' => false, 'error' => 'Credenciales inválidas'], 401);
        }

        if ($rol && $user['rol'] !== $rol) {
            json_response(['ok' => false, 'error' => 'Este usuario no tiene el rol seleccionado'], 403);
        }

        session_regenerate_id(true);

        unset($user['password_hash']);
        $_SESSION['user'] = $user;

        json_response(['ok' => true, 'user' => $user]);
    }

    public function registro(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            view_public('auth/registro', ['title' => 'Registro - GYMFIT']);
            return;
        }

        $in     = json_input();
        $nombre = trim($in['nombre'] ?? '');
        $email  = trim($in['email'] ?? '');
        $pass   = (string) ($in['password'] ?? '');
        $rol    = $in['rol'] ?? '';

        if ($nombre === '' || $email === '' || $pass === '' || !in_array($rol, ['entrenador', 'cliente'], true)) {
            json_response(['ok' => false, 'error' => 'Datos incompletos o rol inválido'], 400);
        }

        if (strlen($pass) < 6) {
            json_response(['ok' => false, 'error' => 'La contraseña debe tener al menos 6 caracteres'], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            json_response(['ok' => false, 'error' => 'Email inválido'], 400);
        }

        try {
            $user = User::create($nombre, $email, $pass, $rol);

            if (!$user) {
                json_response(['ok' => false, 'error' => 'Error al crear el usuario'], 500);
            }

            session_regenerate_id(true);

            $_SESSION['user'] = $user;

            json_response(['ok' => true, 'user' => $user]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23505') {
                json_response(['ok' => false, 'error' => 'Ese email ya está registrado'], 409);
            }

            logger('Error en registro: ' . $e->getMessage(), 'ERROR');
            json_response(['ok' => false, 'error' => 'Error al registrar el usuario'], 500);
        }
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        json_response(['ok' => true]);
    }

    public function me(): void
    {
        $user = current_user();

        if (!$user) {
            json_response(['ok' => false, 'error' => 'No autenticado'], 401);
        }

        json_response(['ok' => true, 'user' => $user]);
    }

    public function seleccionarRol(): void
    {
        view_public('auth/seleccionar-rol', ['title' => 'Seleccionar rol - GYMFIT', 'bodyClass' => 'app-bg']);
    }
}

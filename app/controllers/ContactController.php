<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../models/Contact.php';

class ContactController
{
    public function store(): void
    {
        $in      = json_input();
        $nombre  = trim($in['nombre'] ?? '');
        $email   = trim($in['email'] ?? '');
        $mensaje = trim($in['mensaje'] ?? '');

        if ($nombre === '' || $email === '' || $mensaje === '') {
            json_response(['ok' => false, 'error' => 'Todos los campos son obligatorios'], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            json_response(['ok' => false, 'error' => 'Email inválido'], 400);
        }

        Contact::create($nombre, $email, $mensaje);

        json_response(['ok' => true]);
    }
}

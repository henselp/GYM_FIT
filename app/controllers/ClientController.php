<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../models/Client.php';

class ClientController
{
    public function index(): void
    {
        $u = require_auth('entrenador');

        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'GET') {
            $clientes = Client::findClientsByTrainer((int) $u['id']);

            json_response(['ok' => true, 'clientes' => $clientes]);
        }

        if ($method === 'POST') {
            $in    = json_input();
            $email = trim($in['email'] ?? '');

            if ($email === '') {
                json_response(['ok' => false, 'error' => 'Email requerido'], 400);
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                json_response(['ok' => false, 'error' => 'Email inválido'], 400);
            }

            $cli = Client::findClientByEmail($email);

            if (!$cli || $cli['rol'] !== 'cliente') {
                json_response(['ok' => false, 'error' => 'No existe un cliente con ese email'], 404);
            }

            Client::addToTrainer((int) $u['id'], (int) $cli['id']);

            json_response(['ok' => true]);
        }

        json_response(['ok' => false, 'error' => 'Método no permitido'], 405);
    }
}

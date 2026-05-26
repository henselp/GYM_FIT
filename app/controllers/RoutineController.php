<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../models/Routine.php';

class RoutineController
{
    public function index(): void
    {
        $u = require_auth();

        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'GET') {
            $cid = (int) ($_GET['cliente_id'] ?? 0);

            if ($u['rol'] === 'cliente') {
                $cid = (int) $u['id'];
            }

            if ($cid <= 0) {
                json_response(['ok' => false, 'error' => 'cliente_id requerido'], 400);
            }

            $rutina = Routine::findLatestByClient($cid);

            json_response(['ok' => true, 'rutina' => $rutina ?: null]);
        }

        if ($method === 'POST') {
            if ($u['rol'] !== 'entrenador') {
                json_response(['ok' => false, 'error' => 'Solo entrenadores pueden asignar rutinas'], 403);
            }

            $in            = json_input();
            $cid           = (int) ($in['cliente_id'] ?? 0);
            $contenido     = trim($in['contenido'] ?? '');
            $observaciones = trim($in['observaciones'] ?? '');

            if ($cid <= 0 || $contenido === '') {
                json_response(['ok' => false, 'error' => 'Datos incompletos'], 400);
            }

            $id = Routine::create($cid, (int) $u['id'], $contenido, $observaciones);

            if (!$id) {
                json_response(['ok' => false, 'error' => 'Error al guardar la rutina'], 500);
            }

            json_response(['ok' => true, 'id' => $id]);
        }

        json_response(['ok' => false, 'error' => 'Método no permitido'], 405);
    }

    public function historial(): void
    {
        $u = require_auth('entrenador');

        $routines = Routine::findRoutinesByTrainer((int) $u['id']);

        view_dashboard('entrenador/historial', [
            'title'    => 'Historial de rutinas - GYMFIT',
            'routines' => $routines,
        ]);
    }
}

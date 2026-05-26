<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/helpers.php';

class DashboardController
{
    public function index(): void
    {
        view_public('public/index', ['title' => 'GYMFIT - Entrena duro · Vive fuerte']);
    }

    public function entrenador(): void
    {
        $user = require_auth('entrenador');

        view_dashboard('entrenador/panel', [
            'title' => 'Panel Entrenador - GYMFIT',
            'user' => $user,
        ]);
    }

    public function cliente(): void
    {
        $user = require_auth('cliente');

        view_dashboard('cliente/panel', [
            'title' => 'Mi rutina - GYMFIT',
            'user' => $user,
        ]);
    }

    public function asignarRutina(): void
    {
        $user  = require_auth('entrenador');
        $cid   = (int) ($_GET['cliente'] ?? 0);

        if ($cid <= 0) {
            redirect('/entrenador');
        }

        view_dashboard('entrenador/asignar-rutina', [
            'title' => 'Asignar rutina - GYMFIT',
            'user' => $user,
            'cid'  => $cid,
        ]);
    }
}

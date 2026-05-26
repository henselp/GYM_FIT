<?php

declare(strict_types=1);

return [
    '/'                             => ['DashboardController', 'index'],
    '/login'                        => ['AuthController', 'login'],
    '/registro'                     => ['AuthController', 'registro'],
    '/logout'                       => ['AuthController', 'logout'],
    '/me'                           => ['AuthController', 'me'],
    '/seleccionar-rol'              => ['AuthController', 'seleccionarRol'],

    '/api/login'                    => ['AuthController', 'login'],
    '/api/registro'                 => ['AuthController', 'registro'],
    '/api/logout'                   => ['AuthController', 'logout'],
    '/api/me'                       => ['AuthController', 'me'],
    '/api/clientes'                 => ['ClientController', 'index'],
    '/api/rutinas'                  => ['RoutineController', 'index'],
    '/api/contacto'                 => ['ContactController', 'store'],
    '/api/reportes/usuarios-por-rol'  => ['ReportController', 'dataUsersByRole'],
    '/api/reportes/rutinas-por-fecha' => ['ReportController', 'dataRoutinesByDate'],

    '/entrenador'                   => ['DashboardController', 'entrenador'],
    '/cliente'                      => ['DashboardController', 'cliente'],
    '/asignar-rutina'               => ['DashboardController', 'asignarRutina'],
    '/rutinas/historial'            => ['RoutineController', 'historial'],
    '/reportes'                     => ['ReportController', 'index'],
];

<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../models/Report.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Routine.php';

class ReportController
{
    public function index(): void
    {
        require_auth('entrenador');

        $usersByRole     = Report::usersByRole();
        $routinesByDate  = Report::routinesByDate(30);
        $topTrainers     = Report::trainersWithMostClients();
        $monthlyRegs     = Report::monthlyRegistrations(6);

        view_dashboard('reportes/index', [
            'title'          => 'Reportes estadísticos - GYMFIT',
            'usersByRole'    => $usersByRole,
            'routinesByDate' => $routinesByDate,
            'topTrainers'    => $topTrainers,
            'monthlyRegs'    => $monthlyRegs,
        ]);
    }

    public function dataUsersByRole(): void
    {
        require_auth('entrenador');

        $data = Report::usersByRole();

        json_response(['ok' => true, 'data' => $data]);
    }

    public function dataRoutinesByDate(): void
    {
        require_auth('entrenador');

        $days = (int) ($_GET['days'] ?? 30);
        $days = max(7, min(365, $days));

        $data = Report::routinesByDate($days);

        json_response(['ok' => true, 'data' => $data]);
    }
}

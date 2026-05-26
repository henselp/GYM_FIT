<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class Report
{
    public static function usersByRole(): array
    {
        $stmt = db()->query(
            "SELECT
                rol,
                COUNT(*) AS total,
                ROUND(100.0 * COUNT(*) / SUM(COUNT(*)) OVER ()) AS porcentaje
             FROM usuarios
             GROUP BY rol
             ORDER BY rol"
        );

        return $stmt->fetchAll();
    }

    public static function routinesByDate(int $limitDays = 30): array
    {
        $stmt = db()->prepare(
            "SELECT
                DATE(asignada_en) AS fecha,
                COUNT(*) AS total,
                COUNT(DISTINCT cliente_id) AS clientes_atendidos
             FROM rutinas
             WHERE asignada_en >= CURRENT_DATE - :dias::integer
             GROUP BY DATE(asignada_en)
             ORDER BY fecha"
        );
        $stmt->execute([':dias' => $limitDays]);

        return $stmt->fetchAll();
    }

    public static function trainersWithMostClients(): array
    {
        $stmt = db()->query(
            "SELECT
                u.id, u.nombre, u.email,
                COUNT(ec.cliente_id) AS total_clientes
             FROM usuarios u
             LEFT JOIN entrenador_cliente ec ON ec.entrenador_id = u.id
             WHERE u.rol = 'entrenador'
             GROUP BY u.id, u.nombre, u.email
             ORDER BY total_clientes DESC"
        );

        return $stmt->fetchAll();
    }

    public static function monthlyRegistrations(int $months = 6): array
    {
        $stmt = db()->prepare(
            "SELECT
                TO_CHAR(DATE_TRUNC('month', creado_en), 'YYYY-MM') AS mes,
                COUNT(*) AS total,
                COUNT(*) FILTER (WHERE rol = 'entrenador') AS entrenadores,
                COUNT(*) FILTER (WHERE rol = 'cliente') AS clientes
             FROM usuarios
             WHERE creado_en >= DATE_TRUNC('month', CURRENT_DATE) - :meses::integer * INTERVAL '1 month'
             GROUP BY DATE_TRUNC('month', creado_en)
             ORDER BY mes"
        );
        $stmt->execute([':meses' => $months]);

        return $stmt->fetchAll();
    }
}

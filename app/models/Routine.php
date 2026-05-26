<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class Routine
{
    public static function findLatestByClient(int $clientId): ?array
    {
        $stmt = db()->prepare(
            "SELECT r.*, ent.nombre AS entrenador_nombre
             FROM rutinas r
             JOIN usuarios ent ON ent.id = r.entrenador_id
             WHERE r.cliente_id = :c
             ORDER BY r.asignada_en DESC LIMIT 1"
        );
        $stmt->execute([':c' => $clientId]);

        return $stmt->fetch() ?: null;
    }

    public static function findAllByClient(int $clientId): array
    {
        $stmt = db()->prepare(
            "SELECT r.*, ent.nombre AS entrenador_nombre
             FROM rutinas r
             JOIN usuarios ent ON ent.id = r.entrenador_id
             WHERE r.cliente_id = :c
             ORDER BY r.asignada_en DESC"
        );
        $stmt->execute([':c' => $clientId]);

        return $stmt->fetchAll();
    }

    public static function create(int $clientId, int $trainerId, string $contenido, string $observaciones): ?int
    {
        $stmt = db()->prepare(
            "INSERT INTO rutinas (cliente_id, entrenador_id, contenido, observaciones)
             VALUES (:c, :e, :ct, :ob)
             RETURNING id"
        );
        $stmt->execute([
            ':c'  => $clientId,
            ':e'  => $trainerId,
            ':ct' => $contenido,
            ':ob' => $observaciones,
        ]);

        $row = $stmt->fetch();

        return $row ? (int) $row['id'] : null;
    }

    public static function countByDate(): array
    {
        $stmt = db()->query(
            "SELECT
                DATE(asignada_en) AS fecha,
                COUNT(*) AS total
             FROM rutinas
             GROUP BY DATE(asignada_en)
             ORDER BY fecha"
        );

        return $stmt->fetchAll();
    }

    public static function countByDateRange(string $from, string $to): array
    {
        $stmt = db()->prepare(
            "SELECT
                DATE(asignada_en) AS fecha,
                COUNT(*) AS total
             FROM rutinas
             WHERE asignada_en >= :desde::timestamp
               AND asignada_en <  (:hasta::timestamp + INTERVAL '1 day')
             GROUP BY DATE(asignada_en)
             ORDER BY fecha"
        );
        $stmt->execute([':desde' => $from, ':hasta' => $to]);

        return $stmt->fetchAll();
    }

    public static function findRoutinesByTrainer(int $trainerId): array
    {
        $stmt = db()->prepare(
            "SELECT r.*, u.nombre AS cliente_nombre, u.email AS cliente_email
             FROM rutinas r
             JOIN usuarios u ON u.id = r.cliente_id
             WHERE r.entrenador_id = :e
             ORDER BY r.asignada_en DESC
             LIMIT 100"
        );
        $stmt->execute([':e' => $trainerId]);

        return $stmt->fetchAll();
    }
}

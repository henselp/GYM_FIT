<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class Client
{
    public static function findClientsByTrainer(int $trainerId): array
    {
        $stmt = db()->prepare(
            "SELECT u.id, u.nombre, u.email, u.avatar_url, u.edad, u.objetivo, u.nivel,
                    (SELECT MAX(asignada_en) FROM rutinas r WHERE r.cliente_id = u.id) AS ultima_rutina
             FROM entrenador_cliente ec
             JOIN usuarios u ON u.id = ec.cliente_id
             WHERE ec.entrenador_id = :eid
             ORDER BY u.nombre"
        );
        $stmt->execute([':eid' => $trainerId]);

        return $stmt->fetchAll();
    }

    public static function findClientByTrainer(int $trainerId, int $clientId): ?array
    {
        $stmt = db()->prepare(
            "SELECT u.id, u.nombre, u.email, u.avatar_url, u.edad, u.objetivo, u.nivel
             FROM entrenador_cliente ec
             JOIN usuarios u ON u.id = ec.cliente_id
             WHERE ec.entrenador_id = :eid AND ec.cliente_id = :cid
             LIMIT 1"
        );
        $stmt->execute([':eid' => $trainerId, ':cid' => $clientId]);

        return $stmt->fetch() ?: null;
    }

    public static function findClientByEmail(string $email): ?array
    {
        $stmt = db()->prepare(
            "SELECT id, rol FROM usuarios WHERE email = :e"
        );
        $stmt->execute([':e' => $email]);

        return $stmt->fetch() ?: null;
    }

    public static function addToTrainer(int $trainerId, int $clientId): bool
    {
        $stmt = db()->prepare(
            "INSERT INTO entrenador_cliente (entrenador_id, cliente_id)
             VALUES (:e, :c) ON CONFLICT DO NOTHING"
        );
        $stmt->execute([':e' => $trainerId, ':c' => $clientId]);

        return $stmt->rowCount() > 0;
    }

    public static function findTrainersByClient(int $clientId): array
    {
        $stmt = db()->prepare(
            "SELECT u.id, u.nombre, u.email
             FROM entrenador_cliente ec
             JOIN usuarios u ON u.id = ec.entrenador_id
             WHERE ec.cliente_id = :cid"
        );
        $stmt->execute([':cid' => $clientId]);

        return $stmt->fetchAll();
    }
}

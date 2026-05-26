<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class User
{
    public static function findByEmail(string $email): ?array
    {
        $stmt = db()->prepare(
            "SELECT id, nombre, email, password_hash, rol, avatar_url, edad, objetivo, nivel
             FROM usuarios WHERE email = :email LIMIT 1"
        );
        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = db()->prepare(
            "SELECT id, nombre, email, rol, avatar_url, edad, objetivo, nivel
             FROM usuarios WHERE id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public static function verifyPassword(int $id, string $password): bool
    {
        $stmt = db()->prepare(
            "SELECT (password_hash = crypt(:p, password_hash)) AS ok
             FROM usuarios WHERE id = :id"
        );
        $stmt->execute([':p' => $password, ':id' => $id]);
        $result = $stmt->fetch();

        return $result && $result['ok'] === true;
    }

    public static function create(string $nombre, string $email, string $password, string $rol): ?array
    {
        $stmt = db()->prepare(
            "INSERT INTO usuarios (nombre, email, password_hash, rol)
             VALUES (:n, :e, crypt(:p, gen_salt('bf')), :r)
             RETURNING id, nombre, email, rol"
        );
        $stmt->execute([':n' => $nombre, ':e' => $email, ':p' => $password, ':r' => $rol]);

        return $stmt->fetch() ?: null;
    }

    public static function countByRole(): array
    {
        $stmt = db()->query(
            "SELECT rol, COUNT(*) AS total
             FROM usuarios
             GROUP BY rol
             ORDER BY rol"
        );

        return $stmt->fetchAll();
    }

    public static function countByRoleHistory(): array
    {
        $stmt = db()->query(
            "SELECT
                DATE(creado_en) AS fecha,
                rol,
                COUNT(*) AS total
             FROM usuarios
             GROUP BY DATE(creado_en), rol
             ORDER BY fecha"
        );

        return $stmt->fetchAll();
    }
}

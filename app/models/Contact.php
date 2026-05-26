<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class Contact
{
    public static function create(string $nombre, string $email, string $mensaje): bool
    {
        $stmt = db()->prepare(
            "INSERT INTO contactos (nombre, email, mensaje) VALUES (:n, :e, :m)"
        );
        $stmt->execute([':n' => $nombre, ':e' => $email, ':m' => $mensaje]);

        return $stmt->rowCount() > 0;
    }

    public static function findAll(): array
    {
        $stmt = db()->query(
            "SELECT id, nombre, email, mensaje, enviado_en
             FROM contactos
             ORDER BY enviado_en DESC
             LIMIT 100"
        );

        return $stmt->fetchAll();
    }

    public static function countTotal(): int
    {
        $stmt = db()->query("SELECT COUNT(*) AS total FROM contactos");

        return (int) $stmt->fetch()['total'];
    }
}

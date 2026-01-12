<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Db;

final class Donor
{
    public static function all(): array
    {
        $pdo = Db::pdo();
        return $pdo->query("SELECT id, name, phone, created_at FROM donors ORDER BY created_at DESC;")->fetchAll();
    }

    public static function create(string $name, ?string $phone): void
    {
        $pdo = Db::pdo();
        $stmt = $pdo->prepare("INSERT INTO donors (name, phone) VALUES (:name, :phone);");
        $stmt->execute([
            ':name' => $name,
            ':phone' => $phone,
        ]);
    }

    public static function delete(int $id): void
    {
        $pdo = Db::pdo();
        $stmt = $pdo->prepare("DELETE FROM donors WHERE id = :id;");
        $stmt->execute([':id' => $id]);
    }
}

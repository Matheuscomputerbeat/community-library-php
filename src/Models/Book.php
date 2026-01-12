<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Db;

final class Book
{
    public static function all(string $q = ''): array
    {
        $pdo = Db::pdo();

        if ($q !== '') {
            $stmt = $pdo->prepare("
                SELECT b.id, b.title, b.author, b.status, b.donor_id, d.name AS donor_name, b.created_at
                FROM books b
                LEFT JOIN donors d ON d.id = b.donor_id
                WHERE b.title LIKE :q OR b.author LIKE :q
                ORDER BY b.created_at DESC;
            ");
            $stmt->execute([':q' => '%' . $q . '%']);
            return $stmt->fetchAll();
        }

        return $pdo->query("
            SELECT b.id, b.title, b.author, b.status, b.donor_id, d.name AS donor_name, b.created_at
            FROM books b
            LEFT JOIN donors d ON d.id = b.donor_id
            ORDER BY b.created_at DESC;
        ")->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $pdo = Db::pdo();
        $stmt = $pdo->prepare("
            SELECT id, title, author, status, donor_id
            FROM books
            WHERE id = :id;
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $title, ?string $author, ?int $donorId): void
    {
        $pdo = Db::pdo();
        $stmt = $pdo->prepare("
            INSERT INTO books (title, author, donor_id)
            VALUES (:title, :author, :donor_id);
        ");
        $stmt->execute([
            ':title' => $title,
            ':author' => $author,
            ':donor_id' => $donorId,
        ]);
    }

    public static function update(int $id, string $title, ?string $author, string $status, ?int $donorId): void
    {
        $pdo = Db::pdo();
        $stmt = $pdo->prepare("
            UPDATE books
            SET title = :title,
                author = :author,
                status = :status,
                donor_id = :donor_id
            WHERE id = :id;
        ");
        $stmt->execute([
            ':id' => $id,
            ':title' => $title,
            ':author' => $author,
            ':status' => $status,
            ':donor_id' => $donorId,
        ]);
    }

    public static function delete(int $id): void
    {
        $pdo = Db::pdo();
        $stmt = $pdo->prepare("DELETE FROM books WHERE id = :id;");
        $stmt->execute([':id' => $id]);
    }
}

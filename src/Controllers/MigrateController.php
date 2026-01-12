<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Db;

final class MigrateController
{
    public function run(): void
    {
        $pdo = Db::pdo();

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS donors (
              id INT AUTO_INCREMENT PRIMARY KEY,
              name VARCHAR(120) NOT NULL,
              phone VARCHAR(40) NULL,
              created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            );
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS books (
              id INT AUTO_INCREMENT PRIMARY KEY,
              title VARCHAR(160) NOT NULL,
              author VARCHAR(160) NULL,
              status VARCHAR(20) NOT NULL DEFAULT 'available',
              donor_id INT NULL,
              created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE SET NULL
            );
        ");

        echo "Migração concluída ✅";
    }
}

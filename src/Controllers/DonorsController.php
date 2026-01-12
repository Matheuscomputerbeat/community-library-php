<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\View;
use App\Models\Donor;

final class DonorsController
{
    public function index(): void
    {
        $donors = Donor::all();
        View::render('donors/index', [
            'title' => 'Doadores',
            'donors' => $donors,
            'csrf' => Csrf::token(),
        ]);
    }

    public function create(): void
    {
        View::render('donors/create', [
            'title' => 'Novo doador',
            'csrf' => Csrf::token(),
        ]);
    }

    public function store(): void
    {
        if (!Csrf::check($_POST['_csrf'] ?? null)) {
            http_response_code(403);
            echo 'CSRF inválido';
            return;
        }

        $name = trim((string)($_POST['name'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));

        if (strlen($name) < 2) {
            http_response_code(400);
            echo 'Nome inválido';
            return;
        }

        Donor::create($name, $phone ?: null);
        header('Location: /donors');
    }

    public function delete(): void
    {
        if (!Csrf::check($_POST['_csrf'] ?? null)) {
            http_response_code(403);
            echo 'CSRF inválido';
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        Donor::delete($id);
        header('Location: /donors');
    }
}

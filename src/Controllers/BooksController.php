<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\View;
use App\Models\Book;
use App\Models\Donor;

final class BooksController
{
    public function index(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $books = Book::all($q);

        View::render('books/index', [
            'title' => 'Livros',
            'books' => $books,
            'q' => $q,
        ]);
    }

    public function create(): void
    {
        View::render('books/create', [
            'title' => 'Novo livro',
            'donors' => Donor::all(),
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

        $title = trim((string)($_POST['title'] ?? ''));
        $author = trim((string)($_POST['author'] ?? ''));
        $donorId = (int)($_POST['donor_id'] ?? 0);

        if (strlen($title) < 2) {
            http_response_code(400);
            echo 'Título inválido';
            return;
        }

        Book::create($title, $author ?: null, $donorId ?: null);
        header('Location: /books');
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $book = Book::find($id);

        if (!$book) {
            http_response_code(404);
            echo 'Livro não encontrado';
            return;
        }

        View::render('books/edit', [
            'title' => 'Editar livro',
            'book' => $book,
            'donors' => Donor::all(),
            'csrf' => Csrf::token(),
        ]);
    }

    public function update(): void
    {
        if (!Csrf::check($_POST['_csrf'] ?? null)) {
            http_response_code(403);
            echo 'CSRF inválido';
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $title = trim((string)($_POST['title'] ?? ''));
        $author = trim((string)($_POST['author'] ?? ''));
        $status = trim((string)($_POST['status'] ?? 'available'));
        $donorId = (int)($_POST['donor_id'] ?? 0);

        Book::update($id, $title, $author ?: null, $status, $donorId ?: null);
        header('Location: /books');
    }

    public function delete(): void
    {
        if (!Csrf::check($_POST['_csrf'] ?? null)) {
            http_response_code(403);
            echo 'CSRF inválido';
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        Book::delete($id);
        header('Location: /books');
    }
}

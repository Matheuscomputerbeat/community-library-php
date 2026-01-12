<?php
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

use App\Core\Router;

$router = new Router();

$router->get('/', 'App\Controllers\HomeController@index');
$router->get('/migrate', 'App\Controllers\MigrateController@run');

$router->get('/books', 'App\Controllers\BooksController@index');
$router->get('/books/create', 'App\Controllers\BooksController@create');
$router->post('/books/store', 'App\Controllers\BooksController@store');
$router->get('/books/edit', 'App\Controllers\BooksController@edit');
$router->post('/books/update', 'App\Controllers\BooksController@update');
$router->post('/books/delete', 'App\Controllers\BooksController@delete');

$router->get('/donors', 'App\Controllers\DonorsController@index');
$router->get('/donors/create', 'App\Controllers\DonorsController@create');
$router->post('/donors/store', 'App\Controllers\DonorsController@store');
$router->post('/donors/delete', 'App\Controllers\DonorsController@delete');

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

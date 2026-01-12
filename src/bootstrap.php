<?php
declare(strict_types=1);

session_start();

/**
 * Autoload bem simples (PSR-4 manual)
 * - Em projetos maiores, você usaria Composer. Aqui fica 100% "sem dependências".
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) return;

    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) require $file;
});

use App\Core\Env;

Env::load(__DIR__ . '/../.env');

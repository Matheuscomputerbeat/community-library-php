<?php
declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function token(): string
    {
        if (!isset($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(16));
        }
        return (string)$_SESSION['_csrf'];
    }

    public static function check(?string $token): bool
    {
        $current = $_SESSION['_csrf'] ?? null;
        return is_string($current) && is_string($token) && hash_equals($current, $token);
    }
}

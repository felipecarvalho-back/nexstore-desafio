<?php

declare(strict_types=1);

namespace App\Core;

final class Session
{
    public static function start(): void
    {
        if (PHP_SAPI === 'cli') {
            if (!isset($_SESSION) || !is_array($_SESSION)) {
                $_SESSION = [];
            }
            return;
        }

        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
            ]);
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function remove(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }

    /**
     * Retorna quantidade total de itens no carrinho da sessão ($_SESSION['cart']).
     */
    public static function cartCount(): int
    {
        $cart = self::get('cart', []);
        if (!is_array($cart)) {
            return 0;
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += (int) ($item['quantity'] ?? 0);
        }

        return $total;
    }
}

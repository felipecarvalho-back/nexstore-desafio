<?php

declare(strict_types=1);

// Router para o servidor embutido do PHP: php -S localhost:8000 -t public public/router.php
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestedFile = __DIR__ . $uri;

if ($uri !== '/' && is_file($requestedFile)) {
    return false;
}

require __DIR__ . '/index.php';

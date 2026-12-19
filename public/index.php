<?php

declare(strict_types=1);

use App\Core\Request;
use App\Core\Router;

$config = require dirname(__DIR__) . '/bootstrap/app.php';

$request = Request::capture();
$path = $request->path();

if ($path === '/api' || str_starts_with($path, '/api/')) {
    $router = new Router();
    $registerRoutes = require BASE_PATH . '/config/routes.php';
    $registerRoutes($router);
    $router->dispatch($request, (bool) ($config['app']['debug'] ?? false));
    exit;
}

if ($path === '/') {
    $appName = (string) ($config['app']['name'] ?? 'NexStore - Desafio PHP');
    $lowStockThreshold = (int) ($config['app']['low_stock_threshold'] ?? 5);
    require BASE_PATH . '/views/home.php';
    exit;
}

http_response_code(404);
header('Content-Type: text/html; charset=utf-8');
echo '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><title>404 — Não encontrado</title>';
echo '<style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:#0b1020;color:#e2e8f0;font-family:system-ui,sans-serif}';
echo 'a{color:#60a5fa;text-decoration:none}a:hover{text-decoration:underline}.box{text-align:center;padding:2rem;border:1px solid #1e293b;border-radius:16px;background:#111827}</style></head>';
echo '<body><div class="box"><h1>404</h1><p>Página não encontrada: <code>' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . '</code></p><p><a href="/">Voltar para a NexStore</a></p></div></body></html>';

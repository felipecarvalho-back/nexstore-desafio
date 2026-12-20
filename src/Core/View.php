<?php

declare(strict_types=1);

namespace App\Core;

use Psr\Http\Message\ResponseInterface;
use RuntimeException;

final class View
{
    /**
     * Renderiza uma página de views/pages/{$page}.php dentro de views/layouts/base.php.
     *
     * @param array<string, mixed> $data
     */
    public static function render(
        ResponseInterface $response,
        string $page,
        array $data = [],
        int $status = 200
    ): ResponseInterface {
        $appConfig = require BASE_PATH . '/config/app.php';
        $pageFile = BASE_PATH . '/views/pages/' . $page . '.php';
        $layoutFile = BASE_PATH . '/views/layouts/base.php';

        if (!is_file($pageFile)) {
            throw new RuntimeException("View não encontrada: {$page}");
        }
        if (!is_file($layoutFile)) {
            throw new RuntimeException('Layout base não encontrado: views/layouts/base.php');
        }

        $shared = array_merge([
            'appName' => (string) ($appConfig['name'] ?? 'NexStore - Desafio PHP'),
            'lowStockThreshold' => (int) ($appConfig['low_stock_threshold'] ?? 5),
            'pageTitle' => (string) ($appConfig['name'] ?? 'NexStore'),
            'activeNav' => 'home',
            'pageKey' => $page,
        ], $data);

        extract($shared, EXTR_SKIP);

        ob_start();
        require $pageFile;
        $content = (string) ob_get_clean();

        ob_start();
        require $layoutFile;
        $html = (string) ob_get_clean();

        $response->getBody()->write($html);

        return $response
            ->withHeader('Content-Type', 'text/html; charset=utf-8')
            ->withStatus($status);
    }
}

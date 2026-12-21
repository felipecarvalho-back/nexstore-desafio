<?php

declare(strict_types=1);

namespace Src\Core;

use Psr\Http\Message\ResponseInterface;
use RuntimeException;

final class View
{
    /**
     * Renderiza views/pages/{$page}.php dentro de views/layouts/{$layout}.php.
     *
     * @param array<string, mixed> $data
     */
    public static function render(
        ResponseInterface $response,
        string $page,
        array $data = [],
        string $layout = 'store',
        int $status = 200
    ): ResponseInterface {
        $appConfig = require BASE_PATH . '/config/app.php';
        $pageFile = BASE_PATH . '/views/pages/' . $page . '.php';
        $layoutFile = BASE_PATH . '/views/layouts/' . $layout . '.php';

        if (!is_file($pageFile)) {
            throw new RuntimeException("View não encontrada: views/pages/{$page}.php");
        }
        if (!is_file($layoutFile)) {
            throw new RuntimeException("Layout não encontrado: views/layouts/{$layout}.php");
        }

        $shared = array_merge([
            'appName' => (string) ($appConfig['name'] ?? 'NexStore - Desafio PHP'),
            'lowStockThreshold' => (int) ($appConfig['low_stock_threshold'] ?? 5),
            'pageTitle' => (string) ($appConfig['name'] ?? 'NexStore'),
            'activeNav' => 'home',
            'cartCount' => Session::cartCount(),
            'flashes' => Flash::pull(),
            'authUser' => Session::get('auth_user'),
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

    /**
     * Redirecionamento HTTP 302 padrão (Post/Redirect/Get no MVC).
     */
    public static function redirect(ResponseInterface $response, string $to, int $status = 302): ResponseInterface
    {
        return $response
            ->withHeader('Location', $to)
            ->withStatus($status);
    }
}

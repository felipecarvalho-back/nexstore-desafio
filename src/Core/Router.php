<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

final class Router
{
    /**
     * @var array<int, array{method: string, pattern: string, regex: string, handler: callable|array{0: class-string, 1: string}}>
     */
    private array $routes = [];

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     */
    public function get(string $pattern, callable|array $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     */
    public function post(string $pattern, callable|array $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     */
    public function patch(string $pattern, callable|array $handler): void
    {
        $this->add('PATCH', $pattern, $handler);
    }

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     */
    public function delete(string $pattern, callable|array $handler): void
    {
        $this->add('DELETE', $pattern, $handler);
    }

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     */
    public function add(string $method, string $pattern, callable|array $handler): void
    {
        $normalized = Request::normalizePath($pattern);
        $regex = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $normalized);
        $regex = '#^' . $regex . '$#';

        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $normalized,
            'regex' => $regex,
            'handler' => $handler,
        ];
    }

    public function dispatch(Request $request, bool $debug = false): void
    {
        try {
            $pathMatched = false;

            foreach ($this->routes as $route) {
                if (!preg_match($route['regex'], $request->path(), $matches)) {
                    continue;
                }

                $pathMatched = true;
                if ($route['method'] !== $request->method()) {
                    continue;
                }

                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = rawurldecode($value);
                    }
                }

                $matchedRequest = $request->withParams($params);
                $handler = $route['handler'];

                if (is_array($handler)) {
                    [$class, $action] = $handler;
                    $controller = new $class();
                    $controller->$action($matchedRequest);
                    return;
                }

                $handler($matchedRequest);
                return;
            }

            if ($pathMatched) {
                Response::json([
                    'error' => 'method_not_allowed',
                    'message' => sprintf('Método %s não permitido para %s.', $request->method(), $request->path()),
                ], 405);
                return;
            }

            Response::json([
                'error' => 'not_found',
                'message' => sprintf('Rota não encontrada: %s %s', $request->method(), $request->path()),
            ], 404);
        } catch (Throwable $e) {
            $payload = [
                'error' => 'internal_server_error',
                'message' => $debug ? $e->getMessage() : 'Ocorreu um erro interno ao processar a requisição.',
            ];

            if ($debug) {
                $payload['exception'] = $e::class;
                $payload['file'] = $e->getFile() . ':' . $e->getLine();
            }

            Response::json($payload, 500);
        }
    }
}

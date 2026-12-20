<?php

declare(strict_types=1);

use App\Core\JsonResponder;
use App\Core\View;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpMethodNotAllowedException;
use Slim\Exception\HttpNotFoundException;
use Slim\Factory\AppFactory;

$config = require dirname(__DIR__) . '/bootstrap/app.php';
$debug = (bool) ($config['app']['debug'] ?? false);

$app = AppFactory::create();
$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();

$registerRoutes = require BASE_PATH . '/config/routes.php';
$registerRoutes($app);

$errorMiddleware = $app->addErrorMiddleware($debug, true, true);
$errorMiddleware->setDefaultErrorHandler(
    static function (
        ServerRequestInterface $request,
        Throwable $exception,
        bool $displayErrorDetails
    ) use ($app) {
        $path = $request->getUri()->getPath();
        $isApi = $path === '/api' || str_starts_with($path, '/api/');
        $isAdmin = $path === '/admin' || str_starts_with($path, '/admin/');

        $status = 500;
        $errorCode = 'internal_server_error';
        $message = $displayErrorDetails
            ? $exception->getMessage()
            : 'Ocorreu um erro interno ao processar a requisição.';

        if ($exception instanceof HttpNotFoundException) {
            $status = 404;
            $errorCode = 'not_found';
            $message = sprintf('Rota não encontrada: %s %s', $request->getMethod(), $path);
        } elseif ($exception instanceof HttpMethodNotAllowedException) {
            $status = 405;
            $errorCode = 'method_not_allowed';
            $message = sprintf('Método %s não permitido para %s.', $request->getMethod(), $path);
        }

        $response = $app->getResponseFactory()->createResponse();

        if ($isApi) {
            $payload = [
                'error' => $errorCode,
                'message' => $message,
            ];
            if ($displayErrorDetails && $status === 500) {
                $payload['exception'] = $exception::class;
                $payload['file'] = $exception->getFile() . ':' . $exception->getLine();
            }
            return JsonResponder::json($response, $payload, $status);
        }

        return View::render($response, 'not_found', [
            'pageTitle' => $status === 404 ? 'Página não encontrada — NexStore' : 'Erro — NexStore',
            'activeNav' => '',
            'adminNav' => '',
            'sectionTitle' => 'Não encontrado',
            'sectionSubtitle' => '',
            'statusCode' => $status,
            'errorMessage' => $message,
            'requestedPath' => $path,
        ], $isAdmin ? 'admin' : 'store', $status);
    }
);

$app->run();

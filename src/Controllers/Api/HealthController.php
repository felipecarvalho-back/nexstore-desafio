<?php

declare(strict_types=1);

namespace Src\Controllers\Api;

use Src\Core\Database;
use Src\Core\JsonResponder;
use PDOException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Endpoint JSON em tempo real JÁ IMPLEMENTADO.
 * Alimenta o indicador de status do MySQL na Loja e no Painel Administrativo.
 */
final class HealthController
{
    public function show(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $appConfig = require BASE_PATH . '/config/app.php';
        $dbConfig = Database::config();

        $dbConnected = false;
        $tablesReady = false;
        $message = 'API online e banco de dados pronto para uso.';
        $status = 'ok';
        $missingTables = [];

        try {
            $pdo = Database::getConnection();
            $dbConnected = true;

            $expectedTables = ['products', 'coupons', 'orders', 'order_items', 'stock_movements'];
            $existingTables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
            $missingTables = array_values(array_diff($expectedTables, $existingTables));
            $tablesReady = $missingTables === [];

            if (!$tablesReady) {
                $status = 'db_pending';
                $message = 'Conectado ao MySQL, mas faltam tabelas: ' . implode(', ', $missingTables) . '. Execute: composer db:setup';
            }
        } catch (PDOException $e) {
            $status = 'db_pending';
            if (str_contains($e->getMessage(), '1045')) {
                $message = 'Falha de autenticação no MySQL. Ajuste DB_USERNAME e DB_PASSWORD no arquivo .env.';
            } elseif (str_contains($e->getMessage(), '1049')) {
                $message = sprintf("Banco '%s' ainda não existe. Execute: composer db:setup", $dbConfig['database']);
            } elseif (str_contains($e->getMessage(), '2002')) {
                $message = 'Não foi possível conectar ao servidor MySQL. Verifique se o serviço está ativo.';
            } else {
                $message = 'Banco pendente: ' . $e->getMessage();
            }
        }

        return JsonResponder::json($response, [
            'status' => $status,
            'app' => $appConfig['name'],
            'architecture' => 'Slim 4 MVC + Live API',
            'php_version' => PHP_VERSION,
            'db_driver' => $dbConfig['driver'],
            'db_name' => $dbConfig['database'],
            'db_connected' => $dbConnected,
            'tables_ready' => $tablesReady,
            'missing_tables' => $missingTables,
            'message' => $message,
        ], 200);
    }
}

<?php

declare(strict_types=1);

use Src\Core\Database;

require_once dirname(__DIR__) . '/bootstrap/app.php';

$fresh = in_array('--fresh', $argv, true);
$config = Database::config();
$dbName = (string) $config['database'];
$charset = (string) $config['charset'];
$collation = (string) $config['collation'];

if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbName)) {
    fwrite(STDERR, "ERRO: Nome de banco inválido no .env: {$dbName}\n");
    exit(1);
}

echo "=== NexStore — Setup do Banco de Dados MySQL ===\n";
echo "Host: {$config['host']}:{$config['port']} | Banco: {$dbName} | Usuário: {$config['username']}\n\n";

try {
    $serverPdo = Database::connectServer();
    $serverPdo->exec(
        "CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET {$charset} COLLATE {$collation}"
    );
    echo "[OK] Banco '{$dbName}' garantido.\n";

    $pdo = Database::getConnection();

    if ($fresh) {
        echo "[INFO] Flag --fresh detectada: recriando tabelas...\n";
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        $pdo->exec('DROP TABLE IF EXISTS stock_movements, order_items, orders, coupons, products, users');
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    }

    $schemaSql = file_get_contents(__DIR__ . '/schema.sql');
    if ($schemaSql === false) {
        throw new RuntimeException('Não foi possível ler database/schema.sql.');
    }
    $pdo->exec($schemaSql);
    echo "[OK] Schema aplicado (users, products, coupons, orders, order_items, stock_movements).\n";

    $productCount = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    $userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($productCount === 0 || $userCount === 0) {
        $seedsSql = file_get_contents(__DIR__ . '/seeds.sql');
        if ($seedsSql === false) {
            throw new RuntimeException('Não foi possível ler database/seeds.sql.');
        }
        $pdo->exec($seedsSql);
        echo "[OK] Seeds iniciais inseridos com sucesso.\n";
    } else {
        echo "[INFO] Tabelas já possuem dados ({$userCount} usuários, {$productCount} produtos). Seeds ignorados (use 'composer db:fresh' para resetar).\n";
    }

    echo "\nSetup concluído! Execute 'composer serve' para iniciar a aplicação.\n";
    exit(0);
} catch (PDOException $e) {
    fwrite(STDERR, "\n[ERRO PDO] {$e->getMessage()}\n");

    if (str_contains($e->getMessage(), '1045')) {
        fwrite(
            STDERR,
            "\nDica: Falha de autenticação no MySQL.\n" .
            "Edite o arquivo '.env' na raiz do projeto e informe DB_USERNAME e DB_PASSWORD corretos.\n"
        );
    } elseif (str_contains($e->getMessage(), '2002')) {
        fwrite(
            STDERR,
            "\nDica: Não foi possível conectar ao servidor MySQL.\n" .
            "Verifique se o serviço MySQL está em execução e se DB_HOST/DB_PORT estão corretos no '.env'.\n"
        );
    }

    exit(1);
} catch (Throwable $e) {
    fwrite(STDERR, "\n[ERRO] {$e->getMessage()}\n");
    exit(1);
}

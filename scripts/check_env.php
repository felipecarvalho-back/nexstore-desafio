<?php

declare(strict_types=1);

use App\Core\Database;

require_once dirname(__DIR__) . '/bootstrap/app.php';

echo "=== Diagnóstico do Ambiente — NexStore ===\n\n";

$allOk = true;

$printCheck = static function (string $label, bool $ok, string $detail = '') use (&$allOk): void {
    if (!$ok) {
        $allOk = false;
    }
    $badge = $ok ? '[OK]  ' : '[FAIL]';
    echo "{$badge} {$label}" . ($detail !== '' ? " — {$detail}" : '') . "\n";
};

$printCheck('PHP >= 8.2', version_compare(PHP_VERSION, '8.2.0', '>='), PHP_VERSION);
$printCheck('Extensão PDO', extension_loaded('pdo'));
$printCheck('Extensão pdo_mysql', extension_loaded('pdo_mysql'));
$printCheck('Extensão json', extension_loaded('json'));
$printCheck('Arquivo .env presente', file_exists(BASE_PATH . '/.env'));
$printCheck('Autoload Composer', file_exists(BASE_PATH . '/vendor/autoload.php'));

$config = Database::config();
$dbName = (string) $config['database'];
echo "\n--- MySQL ({$config['host']}:{$config['port']} / db: {$dbName} / user: {$config['username']}) ---\n";

try {
    $server = Database::connectServer();
    $version = (string) $server->query('SELECT VERSION()')->fetchColumn();
    $printCheck('Conexão com servidor MySQL', true, "versão {$version}");

    try {
        $pdo = Database::getConnection();
        $printCheck("Acesso ao banco '{$dbName}'", true);

        $expectedTables = ['products', 'coupons', 'orders', 'order_items', 'stock_movements'];
        $existing = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        $missing = array_values(array_diff($expectedTables, $existing));

        if ($missing === []) {
            $printCheck('Tabelas do desafio criadas', true, implode(', ', $expectedTables));
        } else {
            $printCheck(
                'Tabelas do desafio criadas',
                false,
                'faltando: ' . implode(', ', $missing) . ' (rode: composer db:setup)'
            );
        }
    } catch (PDOException $e) {
        $printCheck("Acesso ao banco '{$dbName}'", false, $e->getMessage() . ' (rode: composer db:setup)');
    }
} catch (PDOException $e) {
    $hint = str_contains($e->getMessage(), '1045')
        ? 'ajuste DB_USERNAME e DB_PASSWORD no arquivo .env'
        : 'verifique se o MySQL está ativo';
    $printCheck('Conexão com servidor MySQL', false, "{$e->getMessage()} ({$hint})");
}

echo "\n" . ($allOk ? "Ambiente pronto para o desafio!\n" : "Existem pendências acima antes de iniciar o banco/API.\n");
exit($allOk ? 0 : 1);

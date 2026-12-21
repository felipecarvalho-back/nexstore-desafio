<?php

declare(strict_types=1);

namespace Src\Core;

use PDO;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;

    /**
     * @return array<string, mixed>
     */
    public static function config(): array
    {
        $configFile = dirname(__DIR__, 2) . '/config/database.php';
        if (!file_exists($configFile)) {
            throw new RuntimeException('Arquivo config/database.php não encontrado.');
        }

        /** @var array<string, mixed> $config */
        $config = require $configFile;
        return $config;
    }

    /**
     * Retorna conexão singleton com o banco configurado no .env.
     */
    public static function getConnection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $config = self::config();
        $dsn = sprintf(
            '%s:host=%s;port=%d;dbname=%s;charset=%s',
            $config['driver'],
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset']
        );

        self::$connection = new PDO(
            $dsn,
            (string) $config['username'],
            (string) $config['password'],
            $config['options'] ?? []
        );

        return self::$connection;
    }

    /**
     * Conecta ao servidor MySQL sem selecionar um database específico.
     * Útil para criação do banco em scripts de setup/diagnóstico.
     */
    public static function connectServer(): PDO
    {
        $config = self::config();
        $dsn = sprintf(
            '%s:host=%s;port=%d;charset=%s',
            $config['driver'],
            $config['host'],
            $config['port'],
            $config['charset']
        );

        return new PDO(
            $dsn,
            (string) $config['username'],
            (string) $config['password'],
            $config['options'] ?? []
        );
    }

    public static function resetConnection(): void
    {
        self::$connection = null;
    }
}

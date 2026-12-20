<?php

declare(strict_types=1);

use App\Core\Session;
use Dotenv\Dotenv;

$rootPath = dirname(__DIR__);

if (!defined('BASE_PATH')) {
    define('BASE_PATH', $rootPath);
}

$autoloadPath = $rootPath . '/vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    throw new RuntimeException('Autoload do Composer não encontrado. Execute "composer install".');
}

require_once $autoloadPath;

$dotenv = Dotenv::createImmutable($rootPath);
$dotenv->safeLoad();

$appConfig = require $rootPath . '/config/app.php';
date_default_timezone_set($appConfig['timezone'] ?? 'America/Sao_Paulo');

Session::start();

return [
    'app' => $appConfig,
    'database' => require $rootPath . '/config/database.php',
];

<?php
/*
 * W&D - ERP Assistência Técnica
 * Configuração central do sistema.
 */

if (!defined('BASEPATH')) {
    define('BASEPATH', dirname(__DIR__));
}

/**
 * Carrega variáveis de ambiente do arquivo .env (se existir).
 */
function env_load(string $path): void
{
    if (!is_file($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (!str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        if ((str_starts_with($value, '"') && str_ends_with($value, '"'))
            || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
            $value = substr($value, 1, -1);
        }
        if ($key !== '' && getenv($key) === false) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}

env_load(BASEPATH . '/.env');

function env(string $key, $default = null)
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }
    return $value;
}

return [
    'app' => [
        'name'      => env('APP_NAME', 'W&D - ERP Assistência Técnica'),
        'env'       => env('APP_ENV', 'production'),
        'debug'     => filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN),
        'url'       => rtrim(env('APP_URL', ''), '/'),
        'timezone'  => env('APP_TIMEZONE', 'America/Sao_Paulo'),
        'key'       => env('APP_KEY', 'wd-erp-default-insecure-key-change-me'),
        'version'   => '1.0.0',
    ],
    'database' => [
        'host'     => env('DB_HOST', '127.0.0.1'),
        'port'     => (int) env('DB_PORT', 3306),
        'database' => env('DB_DATABASE', 'wd_assistencia_tecnica'),
        'username' => env('DB_USERNAME', 'root'),
        'password' => env('DB_PASSWORD', ''),
        'charset'  => 'utf8mb4',
    ],
    'session' => [
        'name'     => env('SESSION_NAME', 'WD_ERP_SESSION'),
        'lifetime' => (int) env('SESSION_LIFETIME', 7200),
    ],
    'security' => [
        'login_max_attempts' => (int) env('LOGIN_MAX_ATTEMPTS', 5),
        'login_lock_minutes' => (int) env('LOGIN_LOCK_MINUTES', 15),
    ],
    'backup' => [
        'mysqldump' => env('MYSQLDUMP_PATH', 'C:/xampp/mysql/bin/mysqldump.exe'),
        'mysql'     => env('MYSQL_PATH', 'C:/xampp/mysql/bin/mysql.exe'),
    ],
];

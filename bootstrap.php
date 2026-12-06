<?php
/*
 * W&D - ERP Assistência Técnica
 * Bootstrap da aplicação: configuração, autoload, sessão e helpers.
 */

define('BASEPATH', __DIR__);
define('APP_PATH', BASEPATH . '/app');
define('STORAGE_PATH', BASEPATH . '/storage');
define('PUBLIC_PATH', BASEPATH . '/public');

$config = require BASEPATH . '/config/config.php';

// Disponibiliza a configuração globalmente.
$GLOBALS['config'] = $config;

// Timezone e exibição de erros.
date_default_timezone_set($config['app']['timezone']);
mb_internal_encoding('UTF-8');

if ($config['app']['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}

// Autoloader PSR-4 simplificado para namespaces App\.
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative = substr($class, $len);
    $file = APP_PATH . '/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require APP_PATH . '/Helpers/functions.php';

// Sessão segura.
if (session_status() === PHP_SESSION_NONE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_name($config['session']['name']);
    session_set_cookie_params([
        'lifetime' => $config['session']['lifetime'],
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Gera token CSRF por sessão.
\App\Core\Csrf::ensureToken();

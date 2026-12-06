<?php
/*
 * W&D - ERP Assistência Técnica
 * Front Controller / ponto de entrada.
 */

require __DIR__ . '/bootstrap.php';

use App\Core\Router;

$path = Router::currentPath();

// Redireciona para o instalador quando o sistema ainda não foi instalado.
$installed = is_file(STORAGE_PATH . '/installed.lock');
if (!$installed && !str_starts_with($path, 'install')) {
    header('Location: ' . url('install/'));
    exit;
}

require __DIR__ . '/routes/web.php';

try {
    $router = new Router();
    $router->load(__DIR__ . '/routes/web.php');
    $router->dispatch();
} catch (\PDOException $e) {
    if (config('app.debug')) {
        http_response_code(500);
        echo '<h1>Erro de banco de dados</h1><pre>' . e($e->getMessage()) . '</pre>';
    } else {
        http_response_code(500);
        echo 'Erro interno. Verifique os logs.';
    }
} catch (\Throwable $e) {
    $log = '[' . date('Y-m-d H:i:s') . '] ' . $e->getMessage() . ' em ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL;
    @file_put_contents(STORAGE_PATH . '/logs/app.log', $log, FILE_APPEND);
    if (config('app.debug')) {
        http_response_code(500);
        echo '<h1>Erro no sistema</h1>';
        echo '<p>' . e($e->getMessage()) . '</p>';
        echo '<pre>' . e($e->getTraceAsString()) . '</pre>';
    } else {
        http_response_code(500);
        echo 'Ocorreu um erro interno. Tente novamente.';
    }
}

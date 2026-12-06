<?php

namespace App\Core;

/** Renderização de views com layout. */
class View
{
    public static function render(string $view, array $data = [], string $layout = 'app'): void
    {
        $data['auth'] = Auth::user();
        $data['perfil'] = Auth::perfilSlug();
        $data['can'] = fn(string $permission) => Auth::can($permission);
        $data['license'] = [
            'active'    => License::isActive(),
            'current'   => License::current(),
            'days'      => License::daysRemaining(),
            'expiring'  => License::isExpiringSoon(),
        ];
        extract($data, EXTR_SKIP);

        $viewFile = APP_PATH . '/Views/' . $view . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException('View não encontrada: ' . $view);
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = APP_PATH . '/Views/layouts/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            echo $content;
            return;
        }
        require $layoutFile;
    }

    public static function renderError(int $code, string $message): void
    {
        $data = ['code' => $code, 'message' => $message];
        if (Auth::check()) {
            self::render('errors/index', $data);
            return;
        }
        http_response_code($code);
        $viewFile = APP_PATH . '/Views/errors/index.php';
        extract($data, EXTR_SKIP);
        require $viewFile;
    }
}

<?php

namespace App\Core;

/** Roteador simples baseado em padrões de URI. */
class Router
{
    private array $routes = [];

    public function load(string $file): void
    {
        $this->routes = require $file;
    }

    public static function currentPath(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $base = base_path();
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        $path = trim($path, '/');
        if ($path === '' || $path === 'index.php') {
            return '/';
        }
        return $path;
    }

    public function dispatch(): void
    {
        Auth::checkTimeout();

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $path = self::currentPath();

        foreach ($this->routes as $route) {
            [$routeMethod, $pattern, $handler, $middleware] = array_pad($route, 4, []);
            if (strtoupper($routeMethod) !== strtoupper($method) && $routeMethod !== '*') {
                continue;
            }
            $params = $this->match($pattern, $path);
            if ($params === null) {
                continue;
            }

            $this->runMiddleware($middleware, $path);
            $this->runHandler($handler, $params);
            return;
        }

        // Rota não encontrada
        http_response_code(404);
        if (Auth::check()) {
            View::renderError(404, 'Página não encontrada.');
        } else {
            redirect('login');
        }
    }

    private function match(string $pattern, string $path): ?array
    {
        $pattern = trim($pattern, '/');
        if ($pattern === '') {
            $pattern = '/';
        }
        $regex = preg_replace('#\{([a-zA-Z_]+)\}#', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';
        if (!preg_match($regex, $path, $matches)) {
            return null;
        }
        $params = [];
        foreach ($matches as $key => $value) {
            if (!is_int($key)) {
                $params[$key] = urldecode($value);
            }
        }
        return $params;
    }

    private function runMiddleware(array $middleware, string $path): void
    {
        foreach ($middleware as $mw) {
            if ($mw === 'auth') {
                if (!Auth::check()) {
                    if (is_ajax()) {
                        json_response(['success' => false, 'message' => 'Sessão expirada.'], 401);
                    }
                    Flash::set('warning', 'Faça login para continuar.');
                    redirect('login');
                }
            } elseif ($mw === 'guest') {
                if (Auth::check()) {
                    redirect('dashboard');
                }
            } elseif ($mw === 'license') {
                if (Auth::check() && !License::isActive()) {
                    if (!in_array($path, License::ALLOWED_ROUTES, true)) {
                        $isMaster = Auth::isSuperAdmin();
                        if (is_ajax()) {
                            json_response(['success' => false, 'message' => 'Licença inválida ou expirada.', 'license_blocked' => true], 403);
                        }
                        Flash::set('warning', $isMaster
                            ? 'A licença da instalação está inválida ou expirada. Regularize para liberar o sistema.'
                            : 'A licença do sistema está expirada. Contate o administrador.');
                        redirect('licenca');
                    }
                }
            } elseif (str_starts_with($mw, 'permission:')) {
                $permission = substr($mw, strlen('permission:'));
                Auth::requirePermission($permission);
            }
        }
    }

    private function runHandler(string $handler, array $params): void
    {
        if (!str_contains($handler, '@')) {
            throw new \RuntimeException('Handler inválido: ' . $handler);
        }
        [$controllerName, $action] = explode('@', $handler, 2);
        $class = 'App\\Controllers\\' . $controllerName;

        if (!class_exists($class)) {
            throw new \RuntimeException('Controlador não encontrado: ' . $class);
        }

        $controller = new $class();
        if (!method_exists($controller, $action)) {
            throw new \RuntimeException("Ação {$action} não encontrada em {$class}");
        }

        $ref = new \ReflectionMethod($controller, $action);
        $args = [];
        foreach ($ref->getParameters() as $param) {
            $name = $param->getName();
            if (array_key_exists($name, $params)) {
                $args[] = $params[$name];
            } elseif ($param->isDefaultValueAvailable()) {
                $args[] = $param->getDefaultValue();
            } elseif ($param->allowsNull()) {
                $args[] = null;
            } else {
                $args[] = null;
            }
        }
        $ref->invokeArgs($controller, $args);
    }
}

<?php

namespace Core;

class Router
{
    private static array $routes = [];

    // ----------------------------------------------------------------
    // Route registration
    // ----------------------------------------------------------------

    public static function get(string $path, array|string $handler, string $role = ''): void
    {
        self::$routes['GET'][$path] = ['handler' => $handler, 'role' => $role];
    }

    public static function post(string $path, array|string $handler, string $role = ''): void
    {
        self::$routes['POST'][$path] = ['handler' => $handler, 'role' => $role];
    }

    // ----------------------------------------------------------------
    // Dispatch
    // ----------------------------------------------------------------

    public static function dispatch(string $uri, string $method): void
    {
        $uri    = strtok($uri, '?') ?: '/';
        $uri    = '/' . trim($uri, '/');
        $method = strtoupper($method);

        $routes = self::$routes[$method] ?? [];

        foreach ($routes as $path => $route) {
            $pattern = self::buildPattern($path);
            if (preg_match($pattern, $uri, $matches)) {
                // Role-based access control
                if (!empty($route['role'])) {
                    self::checkAccess($route['role']);
                }

                // Extract named params
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                self::callHandler($route['handler'], $params);
                return;
            }
        }

        // 404
        http_response_code(404);
        $error = '404';
        $message = 'Página não encontrada.';
        include APP_PATH . '/views/errors/error.php';
    }

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------

    private static function buildPattern(string $path): string
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#u';
    }

    private static function checkAccess(string $roles): void
    {
        if (!Auth::check()) {
            Session::setFlash('warning', 'Faça login para continuar.');
            header('Location: /login');
            exit;
        }

        // 'auth' significa qualquer usuário autenticado — não verifica role
        if ($roles === 'auth') {
            return;
        }

        // Suporta aliases como 'owner_admin' → owner ou admin
        $normalized = str_replace('owner_admin', 'owner,admin', $roles);
        $allowed    = array_map('trim', explode(',', $normalized));
        if (!in_array(Auth::user()['role'], $allowed, true)) {
            http_response_code(403);
            $error   = '403';
            $message = 'Você não tem permissão para acessar esta página.';
            include APP_PATH . '/views/errors/error.php';
            exit;
        }
    }

    private static function callHandler(array|string $handler, array $params): void
    {
        if (is_string($handler)) {
            // Formato: 'Controllers\FooController@method'
            [$class, $action] = explode('@', $handler, 2);
        } else {
            [$controllerName, $action] = $handler;
            $class = "Controllers\\{$controllerName}";
        }
        $controller = new $class();
        $controller->$action($params);
    }
}

<?php
declare(strict_types=1);

final class Router
{
    public function dispatch(): void
    {
        $route = inputString($_GET, 'r', 'home');
        $routes = require ROOT_PATH . '/routes/web.php';

        if (!isset($routes[$route])) {
            http_response_code(404);
            $route = '404';
        } elseif ($route === '404') {
            http_response_code(404);
        }
        [$class, $method] = $routes[$route];
        (new $class())->$method();
    }
}

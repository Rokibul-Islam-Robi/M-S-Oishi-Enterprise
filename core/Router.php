<?php
declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function get(string $pattern, string $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, string $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    public function match(array $methods, string $pattern, string $handler): void
    {
        foreach ($methods as $m) {
            $this->add(strtoupper($m), $pattern, $handler);
        }
    }

    private function add(string $method, string $pattern, string $handler): void
    {
        $regex = preg_replace('#\{([a-zA-Z0-9_]+)\}#', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'regex' => $regex,
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        if ($method === 'HEAD') {
            $method = 'GET';
        }
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (preg_match($route['regex'], $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                [$controllerName, $action] = explode('@', $route['handler']);
                $controllerFile = __DIR__ . '/../app/Controllers/' . str_replace('\\', '/', $controllerName) . '.php';
                if (!file_exists($controllerFile)) {
                    throw new RuntimeException("Controller file not found: {$controllerFile}");
                }
                require_once $controllerFile;
                $shortClass = basename(str_replace('\\', '/', $controllerName));
                $controller = new $shortClass();
                call_user_func_array([$controller, $action], $params);
                return;
            }
        }

        http_response_code(404);
        require_once __DIR__ . '/../app/Controllers/PageController.php';
        (new PageController())->notFound();
    }
}

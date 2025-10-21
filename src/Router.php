<?php
namespace Src;

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable $handler)
    {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function run()
    {
        // sesuaikan dengan nama folder public kamu
        $basePath = '/api-php-native/public';

        // ambil URI sebenarnya
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = str_replace($basePath, '', $uri);
        $uri = rtrim($uri, '/');
        if ($uri === '') $uri = '/';

        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            $pathPattern = preg_replace('#\{[^/]+\}#', '([^/]+)', $route['path']);
            $pathPattern = '#^' . rtrim($pathPattern, '/') . '$#';

            if ($route['method'] === $method && preg_match($pathPattern, $uri, $matches)) {
                array_shift($matches); // hapus match pertama (seluruh string)
                call_user_func_array($route['handler'], $matches);
                return;
            }
        }

        http_response_code(404);
        echo json_encode([
            "success" => false,
            "error" => [
                "code" => 404,
                "message" => "Route not found",
                "path" => $uri
            ]
        ]);
    }
}


<?php

class Router
{
    private array $routes = [];

    // Membuat route GET
    public function get(string $path, callable $callback): void
    {
        $this->routes['GET'][$path] = $callback;
    }

    // Membuat route POST
    public function post(string $path, callable $callback): void
    {
        $this->routes['POST'][$path] = $callback;
    }

    // Menjalankan route sesuai permintaan
    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

        if ($basePath !== '' && $basePath !== '/'
            && strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }

        $path = '/' . trim($path, '/');

        if ($path === '//') {
            $path = '/';
        }

        $callback = $this->routes[$method][$path] ?? null;

        if ($callback !== null) {
            call_user_func($callback);
            return;
        }

        http_response_code(404);
        echo "Halaman tidak ditemukan.";
    }
}

<?php
class Router
{
    private array $routes = [];

    public function get(string $p, string $h): void    { $this->add('GET', $p, $h); }
    public function post(string $p, string $h): void   { $this->add('POST', $p, $h); }
    public function put(string $p, string $h): void    { $this->add('PUT', $p, $h); }
    public function delete(string $p, string $h): void { $this->add('DELETE', $p, $h); }

    private function add(string $method, string $pattern, string $handler): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
        $this->routes[] = [$method, $regex, $handler];
    }

    public function dispatch(): void
    {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $base = base_path();
        if ($base !== '' && str_starts_with($path, $base)) $path = substr($path, strlen($base));
        $path = '/' . trim($path, '/');
        $method = $_SERVER['REQUEST_METHOD'];

        // Protection CSRF sur toute requête qui modifie des données
        if ($method !== 'GET' && !csrf_valid()) {
            http_response_code(419);
            if (str_starts_with($path, '/api/')) {
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Session expirée, rechargez la page.']);
            } else {
                echo 'Session expirée. Rechargez la page et réessayez.';
            }
            return;
        }

        foreach ($this->routes as [$m, $regex, $handler]) {
            if ($m === $method && preg_match($regex, $path, $match)) {
                $params = array_values(array_filter($match, 'is_string', ARRAY_FILTER_USE_KEY));
                [$class, $action] = explode('@', $handler);
                try {
                    (new $class())->$action(...$params);
                } catch (Throwable $e) {
                    http_response_code(500);
                    echo config('app.debug') ? '<pre>' . e($e->getMessage()) . "\n" . e($e->getTraceAsString()) . '</pre>' : 'Erreur serveur.';
                }
                return;
            }
        }
        http_response_code(404);
        (new Controller())->notFound();
    }
}

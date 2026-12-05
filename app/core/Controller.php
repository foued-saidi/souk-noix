<?php
class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        extract($data);
        ob_start();
        require ROOT . "/app/views/$view.php";
        $content = ob_get_clean();
        require ROOT . "/app/views/$layout.php";
    }

    protected function json($data, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /** Corps de la requête : JSON ou formulaire. */
    protected function input(): array
    {
        if (str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
            return json_decode(file_get_contents('php://input'), true) ?? [];
        }
        return $_POST;
    }

    protected function requireClient(): array
    {
        if (!Auth::check()) {
            $_SESSION['next'] = $_SERVER['REQUEST_URI'];
            flash('info', 'Connectez-vous pour passer commande.');
            redirect('/login');
        }
        return Auth::user();
    }

    protected function requireAdmin(): array
    {
        if (!Auth::isAdmin()) redirect('/admin/login');
        return Auth::user();
    }

    public function notFound(): void
    {
        $this->view('errors/404', ['title' => 'Page introuvable']);
    }
}

<?php
declare(strict_types=1);

// Serveur intégré PHP : laisser passer les fichiers statiques
if (PHP_SAPI === 'cli-server') {
    $p = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($p !== '/' && is_file(__DIR__ . $p)) return false;
}

session_start();
define('ROOT', dirname(__DIR__));

spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $file = ROOT . "/app/$dir/$class.php";
        if (is_file($file)) { require $file; return; }
    }
});

require ROOT . '/app/core/helpers.php';

$router = new Router();
require ROOT . '/app/config/routes.php';
$router->dispatch();

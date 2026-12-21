<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

require APP_PATH . '/autoload.php';
require APP_PATH . '/helpers.php';

session_start();
$router = new App\Core\Router();
require BASE_PATH . '/routes/web.php';

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    view('errors/500', ['message' => config('debug') ? $error->getMessage() : null]);
}
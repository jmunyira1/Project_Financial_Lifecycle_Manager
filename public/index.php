<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', '/'); // <-- root of your site

require __DIR__ . '/../vendor/autoload.php';

$router = new AltoRouter();




$router->setBasePath('');


require __DIR__ . '/../app/Config/routes.php';


$match = $router->match();





if ($match) {
    $target = $match['target'];


    if (is_string($target) && strpos($target, '#') !== false) {
        [$controllerName, $method] = explode('#', $target);

        $controllerClass = "\\App\\Controllers\\$controllerName";

        if (class_exists($controllerClass) && method_exists($controllerClass, $method)) {
            $controller = new $controllerClass();
            call_user_func_array([$controller, $method], $match['params']);
        } else {
            header($_SERVER["SERVER_PROTOCOL"] . ' 500 Internal Server Error');
            echo "Method or controller not found.";
        }
    } elseif (is_callable($target)) {
        call_user_func_array($target, array_merge($match['params'], ['router' => $router]));
    } else {
        header($_SERVER["SERVER_PROTOCOL"] . ' 404 Not Found');
        echo "404 - Route target not callable.";
    }
} else {

    header($_SERVER["SERVER_PROTOCOL"] . ' 404 Not Found');
    $pageTitle = "Page Not Found";

    include __DIR__ . '/../app/views/partials/header.php';
    include __DIR__ . '/../app/views/errors/404.php';
    include __DIR__ . '/../app/views/partials/footer.php';
}

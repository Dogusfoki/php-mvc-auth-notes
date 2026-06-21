<?php

session_start();

const BASE_PATH = __DIR__ . '/../';

require BASE_PATH . 'functions.php';

spl_autoload_register(function ($class) {
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    $file = BASE_PATH . "{$class}.php";

    if (file_exists($file)) {
        require $file;
    }
});

require BASE_PATH . 'bootstrap.php';

$router = new \Core\Router();

require BASE_PATH . 'routes.php';

require BASE_PATH . 'Core/Session.php';

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];
$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];

$router->route($uri, $method);

\Core\Session::unflash();

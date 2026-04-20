<?php

require_once 'app/HomeController.php';

// echo 'hi man';

$uri = $_SERVER['REQUEST_URI'];
$page = explode('/', $uri)[2];

if ($page === '' || $page === 'index.php') {
    $controller = new HomeController();
    $controller->index();
} else {
    http_response_code(404);
    echo "Страница не найдена";
    die();
}

function pre($var)
{
    echo '<pre>';
    print_r($var);
    echo '</pre>';
}

// pre($serv);
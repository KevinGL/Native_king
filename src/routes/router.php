<?php
require("../src/routes/web.php");

if(array_key_exists($_SERVER['REQUEST_URI'], $routes))
{
    $controller = $routes[$_SERVER['REQUEST_URI']]['controller'];
    $method = $routes[$_SERVER['REQUEST_URI']]['method'];

    include '../src/Controller/' . $controller . '.php';

    if(!file_exists('../src/Controller/' . $controller . '.php'))
    {
        include '../templates/errors/Controller.php';
    }

    else
    {
        $instance = new $controller;
        $template = $instance->{$method}();

        echo $template;
    }
}

else
{
    include '../templates/errors/404.php';
}
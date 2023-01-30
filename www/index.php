<?php
require_once 'backend/Router.php';

$router = new Router();

$router->addRoute('|^/$|', function() {
    require 'list.php';
});
$router->addRoute('|^/add$|', function() {
    require 'add.php';
});

$router->route($_SERVER['REQUEST_URI']);

<?php
use Common\App;
use Common\Response;
use Common\Router;
use Common\Template;
use Controller\PageNotFoundController;
use Controller\Product\CreateController;
use Controller\Product\ListController;
use Model\Database;

const DS = DIRECTORY_SEPARATOR;
const BASE_PATH = __DIR__;
const   LOCALES_PATH = BASE_PATH. DS . "locales";
const   APP_PATH = BASE_PATH. DS . "app";

include "Autoload.php";
    //app container with dependencies
    $app = new App;

    $app->register(Database::class, function (){
        return new Database;
    });
    $app->register(Template::class, function ($app){
        return new Template($app->get(Response::class));
    });
    $app->register(Response::class, function (){
        return new Response;
    });
    $app->register(Router::class, function ($app){
        return new Router($app);
    });
    $app->register(ListController::class, function ($app){
        return new ListController($app->get(Database::class),$app->get(Template::class));
    });
    $app->register(CreateController::class, function ($app){
        return new CreateController($app->get(Template::class));
    });
    $app->register(PageNotFoundController::class, function ($app){
        return new PageNotFoundController($app->get(Template::class));
    });

    $router = $app->get(Router::class);
    $router->get("/", ListController::class);
    $router->get("/product/create", CreateController::class);
    $router->get("/product/create", CreateController::class);

    echo $router->dispatch()->execute();

///**
// * @var ListController $listController;
// */
//
//    $listController = $app->get(ListController::class);
//    $listController->execute();


//    $router->get("/product/save", SaveController::class);
//    $router->get("/product/create", CreateController::class);


//var_dump(new Common\Response);

//    require_once "routes.php";


//$db = new Database();
//var_dump($db->fetchAll());


exit();


session_start();

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

$envoirmentIsInDevelopment = $_SERVER['PROJECT_ENV'] == "debug";

if($envoirmentIsInDevelopment){
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}
// maybe also chaning to have each product its own class with its validation extending one general product class

try {
    $db = new Database();
    var_dump($db->fetchAll());

    echo (new Response)->message();
}catch (Exception $exception){
    $logger = new Logger;
    if($envoirmentIsInDevelopment) {
        echo $logger->trace($exception);
    } else{
        echo "Whoops, something went wrong";
    }
    $logger->saveException($exception);
}

//
//
//$router = new Router();
//
//$router->addRoute('|^/$|', function() {
//    require 'list.php';
//});
//$router->addRoute('|^/add$|', function() {
//    require 'add.php';
//});
//
//$router->route($_SERVER['REQUEST_URI']);

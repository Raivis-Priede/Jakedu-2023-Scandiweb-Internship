<?php
require_once "app/Database.php";
require_once "app/Common/Response.php";
require_once "app/Common/Logger.php";

const DS = DIRECTORY_SEPARATOR;
const BASE_PATH = __DIR__;
const   LOCALES_PATH = BASE_PATH. DS . "locales";
const   APP_PATH = BASE_PATH. DS . "app";

include "Autoload.php";

var_dump(new Common\Response);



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

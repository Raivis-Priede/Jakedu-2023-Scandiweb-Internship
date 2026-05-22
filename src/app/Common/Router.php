<?php
namespace Common;
use Controller\PageNotFoundController;
use Controller\Product\CreateController;
use Controller\Product\ListController;
use Controller\Product\SaveController;

class Router
{
    protected array $routes;
    private App $app;

    public function __construct(App  $app)
    {

        $this->app = $app;
    }

    public function get(string $url, string $controllerClass)
    {
        $this->routes["get"][$url] = $controllerClass;
    }
    public function post(string $url, string $controllerClass)
    {
        $this->routes["post"][$url] = $controllerClass;
    }
    public function dispatch(): Controller
    {
        $page = $_SERVER["REQUEST_URI"] ?? null;
        $getRoute = $this->routes["get"][$page] ?? null;
        $postRoute = $this->routes["post"][$page] ?? null;

        if(!$getRoute && !$postRoute){
            return $this->app->get(PageNotFoundController::class);
        }
        if($_SERVER["REQUEST_METHOD"] == "GET"){
            return $this->app->get($this->routes["get"][$page]);
        }
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            return $this->app->get(["post"][$page]);
        }
    }
}


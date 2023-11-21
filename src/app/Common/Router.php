<?php
class Router
{
    private $routes = array();
    
    public function addRoute($regex, $callback) {
        $this->routes[$regex] = $callback;
    }
    public function route($url) {
        foreach ($this->routes as $regex => $callback) {
            if (preg_match($regex, $url, $matches)) {
                array_shift($matches);
                call_user_func_array($callback, $matches);
                return;
            }
        }
        if (!preg_match($regex, $url, $matches)) {
            http_response_code(404);
            require "views/404_view.html";
            die();
        }
    }
}

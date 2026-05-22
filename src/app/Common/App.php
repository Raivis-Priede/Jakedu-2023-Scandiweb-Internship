<?php
namespace Common;
use Controller\Product\ListController;

class App
{
    protected array $dependencies;
    public function register(string $class, callable $instance): void
    {
        $this->dependencies[$class] = $instance;
    }

    public function get(string $class)
    {
        return call_user_func($this->dependencies[$class], $this);
    }

}

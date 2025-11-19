<?php

namespace App\Core;

use RuntimeException;

class Application
{
    private Router $router;
    private Container $container;

    public function handleRequest(Request $request) {
        if (!isset($this->router))
            throw new \RuntimeException("No router set");

        $uri = explode('?', $request->getUri())[0];

        $routeResolved = $this->router->resolve($uri);

        $class = $routeResolved['class'];
        $method = $routeResolved['method'];
        $params = $routeResolved['params'];

        if (! class_exists($class))
        {
            throw new RuntimeException("Class '{$class}' does not exist");
        }

        if (! method_exists($class, $method))
        {
            throw new RuntimeException("Controller class does not have method '{$method}'");
        }

        // var_dump($class, $method, $params);
        // die();

        $controllerObj = new $class($this->container, $request);

        echo $controllerObj->{$method}(...$params);
    }

    public function setRouter(Router $router) 
    {
        $this->router = $router;
    }

    public function setContainer(Container $container)
    {
        $this->container = $container;
    }

    public function getRouter() 
    {
        return $this->router;
    }

    public function getContainer()
    {
        return $this->container;
    }
}
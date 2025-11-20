<?php

namespace App\Core;

use RuntimeException;

/**
 * @class Application
 * 
 * @brief Центральный класс приложения. Через него обрабатывается пользовательский запрос.
 * 
 * \dot
 * digraph G {
 *   Router -> Application -> Controller;
 * }
 * \enddot
 * 
 */
class Application
{
    private Router $router;
    private Container $container;

    /**
     * @brief Обрабатывает входящий запрос.
     *
     * @param Request $request Объект HTTP-запроса пользователя
     *
     * @throws RuntimeException Если роутер не установлен.
     * @throws RuntimeException Если указанный в маршруте класс контроллера не существует.
     * @throws RuntimeException Если в контроллере отсутствует указанный метод.
     */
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

    /**
     * @brief Устанавливает объект роутера для приложения.
     *
     * @param Router $router Объект роутера.
     */
    public function setRouter(Router $router) 
    {
        $this->router = $router;
    }

    /**
     * @brief Устанавливает объект контейнера для приложения.
     *
     * Контейнер используется для получения зависимостей, паттерн Service Locator.
     * 
     * @param Container $container Объект роутера.
     */
    public function setContainer(Container $container)
    {
        $this->container = $container;
    }

    /**
     * @brief Получение текущего объекта роутера.
     * 
     * @return Router
     */
    public function getRouter() 
    {
        return $this->router;
    }

    /**
     * @brief Получение текущего объекта контейнера.
     * 
     * @return Container
     */
    public function getContainer()
    {
        return $this->container;
    }
}
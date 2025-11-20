<?php

namespace App\Controller;

use App\Core\Config;
use App\Core\Container;
use App\Core\Request;

/**
 * @class AbstractController
 * 
 * @brief Общий предок каждого контроллера
 */
abstract class AbstractController
{
    /**
     * @brief Общий конструктор для каждого контроллера.
     * 
     * @param Container $container объект контейнера, откуда контроллер может брать зависимости (паттерн Service Locator)
     * @param Request $request объект реквеста, хранит в себе все переданные сервером параметры (включая заголовки HTTP)
     */
    public function __construct(
        protected Container $container,
        protected Request $request,
    )
    {}
    
    /**
     * @brief Метод для вызова вьюшки с параметрами.
     * 
     * @param string $path название файла вьюшки в директории View/.
     * @param array $data массив с передаваемой во вьюшку информацией.
     */
    protected function view(string $path, array $data = [])
    {
        ob_start();
        extract($data);
        require '../' . $this->container->get(Config::class)->get('views_path') . '/' . $path . '.php';
        return ob_get_clean();
    }
}
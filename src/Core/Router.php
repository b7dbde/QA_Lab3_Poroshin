<?php

namespace App\Core;

/**
 * @class Router
 * 
 * @brief Простой маршрутизатор запросов по URI.
 *
 * Класс сопоставляет запрошенный URI с картой маршрутов ($map),
 * поддерживает маршруты на основе регулярных выражений с параметрами.
 */
class Router
{
    /**
     * @brief Создает новый экземпляр роутера.
     * 
     * @param array $map
     * Ожидается, что $map имеет формат:
     * [
     *     '/events/'            => [ControllerClass::class, 'methodName'],
     *     '#^/events/(\d+)/$#'  => [ControllerClass::class, 'show'],
     * ]
     * где ключ – это регулярное выражение, а значение – массив [класс контроллера, метод контроллера].
     */
    public function __construct(
        private array $map
    ) {}

    /**
     * @brief Находит путь, соответствующий запрошенному URI.
     * 
     * Возвращает массив с ключами:
     * 'class'  => строка с именем класса контроллера,
     * 'method' => строка с именем вызываемого метода,
     * 'params' => массив path-параметров.
     *
     * @param string $uri Запрошенный URI.
     *
     * @throws \RuntimeException Если маршрут для указанного URI не найден.
     *
     * @return array Ассоциативный массив с информацией о маршруте.
     */
    public function resolve(string $uri)
    {
        if (substr($uri, -1, 1) !== '/')
        {
            $uri .= '/';
        }

        foreach ($this->map as $pattern => $endp) {
            if ($pattern === $uri) {
                $res = $endp;
                $params = [];
                break;
            }

            $matches = [];

            if (@preg_match($pattern, '') === false) {
                continue;
            }

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                
                $res = $endp;
                $params = $matches;
                break;
            }
        }

        if (isset($res) && $res !== null)
        {
            return [
                'class'     => $res[0],
                'method'    => $res[1],
                'params'    => $params,
            ];
        }

        throw new \RuntimeException("No route found for URI: {$uri}");
    }
}

<?php

namespace App\Core;

/**
 * @class Request
 * 
 * @brief Обертка над HTTP-запросом.
 *
 * Класс предоставляет удобные методы для доступа к переданным клиентом параметрам.
 */
class Request
{
    private string $method;
    private string $uri;
    private array $headers;
    private array $getParams;
    private array $postParams;

    /**
     * @brief Создает объект запроса на основании суперглобальных массивов.
     */
    public function __construct()
    {
        $this->method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $this->uri = $_SERVER['REQUEST_URI'] ?? '/';
        $this->headers = getallheaders();
        $this->getParams = $_GET ?? [];
        $this->postParams = $_POST ?? [];
    }

    /**
     * @brief Возвращает метод HTTP-запроса.
     *
     * @return string Метод запроса (GET, POST, PUT, DELETE, PATCH).
     */
    public function getMethod()
    {
        return $this->method;
    }

    /**
     * @brief Возвращает URI запроса.
     * 
     * Включает также query-параметры, если есть
     * 
     * @return string URI
     */
    public function getUri()
    {
        return $this->uri;
    }

    /**
     * @brief Возвращает параметры из заголовка HTTP-запроса.
     *
     * Если указан ключ, возвращается значение конкретного заголовка.
     * Если ключ не передан, возвращается массив всех заголовков.
     *
     * @param string|null $key Имя заголовка.
     *
     * @return array|string|null
     */    
    public function getHeaders(string | null $key = null)
    {
        if (is_string($key))
            return $this->headers[$key];

        return $this->headers;
    }

    /**
     * @brief Возвращает query-параметры (GET).
     *
     * Если указан ключ, возвращается конкретное значение или null,
     * если такого параметра нет. Без ключа возвращается весь массив $_GET.
     *
     * @param string|null $key Имя параметра.
     *
     * @return array|string|null
     */
    public function retrieveGetParams(string | null $key = null)
    {
        if (is_string($key))
            return $this->getParams[$key] ?? null;

        return $this->getParams;
    }

    /**
     * @brief Возвращает параметры тела запроса (POST).
     *
     * Если указан ключ, возвращается конкретное значение
     * Без ключа возвращается весь массив $_POST.
     *
     * @param string|null $key Имя параметра.
     *
     * @return array|string|null
     */
    public function retrievePostParams(string | null $key = null)
    {
        if (is_string($key))
            return $this->postParams[$key];

        return $this->postParams;
    }
}
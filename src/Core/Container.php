<?php

namespace App\Core;

use RuntimeException;

/**
 * @class Container
 * 
 * @brief Контейнер зависимостей.
 *
 * Позволяет регистрировать фабрики, конкретные экземпляры и получать объекты по ключу или типу.
 */
class Container
{
    private array $bindings = [];
    private array $instances = [];

    /**
     * @brief Регистрирует фабрику для создания объекта по ключу.
     *
     * @param string $key Название сервиса.
     * @param callable $factory Фабрика, которая принимает Container и возвращает объект.
     * @param bool $singleton Если true, объект будет создаваться один раз и храниться во время всего выполнения.
     *
     * @return void
     */
    public function bind(string $key, callable $factory, bool $singleton = true): void
    {
        $this->bindings[$key] = [
            'factory' => $factory,
            'singleton'  => $singleton,
        ];
    }

    /**
     * @brief Регистрирует сервис как singleton.
     *
     * Упрощённый вызов bind() c $singleton = true.
     *
     * @param string $key Название сервиса.
     * @param callable $factory $factory Фабрика, которая принимает Container и возвращает объект.
     *
     * @return void
     */
    public function singleton(string $key, callable $factory): void
    {
        $this->bind($key, $factory, true);
    }

    /**
     * @brief Регистрирует объект в контейнере.
     * 
     * Используется, если экземпляр создается вручную и его нужно сделать доступным через контейнер.
     *
     * @param string $key Идентификатор сервиса.
     * @param mixed  $object Получаемый объект.
     *
     * @return void
     */
    public function instance(string $key, mixed $object): void
    {
        $this->instances[$key] = $object;
    }

    /**
     * @brief Получает объект по ключу.

     * @param string $key Название сервиса.
     *
     * @throws RuntimeException Если для указанного ключа нет привязки.
     *
     * @return mixed Экземпляр сервиса.
     */
    public function get(string $key): mixed
    {
        if (array_key_exists($key, $this->instances)) {
            return $this->instances[$key];
        }

        if (!isset($this->bindings[$key])) {
            throw new RuntimeException("Nothing bound for key: {$key}");
        }

        $binding = $this->bindings[$key];

        $object = ($binding['factory'])($this);

        if ($binding['singleton']) {
            $this->instances[$key] = $object;
        }

        return $object;
    }
}

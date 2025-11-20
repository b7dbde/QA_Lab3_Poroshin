<?php

namespace App\Core;

/**
 * @class Config
 * 
 * @brief Класс конфига, глобальный объект (паттерн Singleton)
 *
 * Класс загружает настройки из файла config.php и предоставляет к ним доступ через методы get() и set().
 */
class Config
{
    private static ?Config $instance = null;

    private array $map;

    private function __construct()
    {
        $this->map = require "../src/config.php";
    }

    /**
     * @brief Возвращает единственный экземпляр Config.
     *
     * Если объект еще не создан, он будет инициализирован при первом вызове.
     *
     * @return Config Экземпляр класса Config.
     */
    public static function getInstance(): Config
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * @brief Получает значение конфига по ключу.

     * @param string $key ключ в конфигурации.
     * @param mixed $default значение по умолчанию, если ключ не найден.
     *
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        return $this->map[$key] ?? $default;
    }

    /**
     * @brief Устанавливает значение конфига по ключу.
     * 
     * @param string $key ключ в конфигурации.
     * @param mixed $value сохраняемое значение.
     *
     * @return void
     */

    public function set(string $key, $value): void
    {
        $this->map[$key] = $value;
    }    
}
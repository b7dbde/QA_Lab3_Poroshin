<?php

namespace App\Core;

class Config
{
    private static ?Config $instance = null;

    private array $map;

    private function __construct()
    {
        $this->map = require "../src/config.php";
    }

    public static function getInstance(): Config
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function get(string $key, $default = null)
    {
        return $this->map[$key] ?? $default;
    }

    public function set(string $key, $value): void
    {
        $this->map[$key] = $value;
    }    
}
<?php

namespace App\Core;

use RuntimeException;

class Container
{
    private array $bindings = [];
    private array $instances = [];

    public function bind(string $key, callable $factory, bool $singleton = true): void
    {
        $this->bindings[$key] = [
            'factory' => $factory,
            'singleton'  => $singleton,
        ];
    }

    public function singleton(string $key, callable $factory): void
    {
        $this->bind($key, $factory, true);
    }

    public function instance(string $key, mixed $object): void
    {
        $this->instances[$key] = $object;
    }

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

    public function getByType(string $classOrInterface): mixed
    {
        return $this->get($classOrInterface);
    }
}

<?php

namespace App\Core;

class Router
{
    public function __construct(
        private array $map
    ) {}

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

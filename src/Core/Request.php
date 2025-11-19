<?php

namespace App\Core;

class Request
{
    private string $method;
    private string $uri;
    private array $headers;
    private array $getParams;
    private array $postParams;

    public function __construct()
    {
        $this->method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $this->uri = $_SERVER['REQUEST_URI'] ?? '/';
        $this->headers = getallheaders();
        $this->getParams = $_GET ?? [];
        $this->postParams = $_POST ?? [];
    }

    public function getMethod()
    {
        return $this->method;
    }

    public function getUri()
    {
        return $this->uri;
    }

    public function getHeaders(string | null $key = null)
    {
        if (is_string($key))
            return $this->headers[$key];

        return $this->headers;
    }

    public function retrieveGetParams(string | null $key = null)
    {
        if (is_string($key))
            return $this->getParams[$key] ?? null;

        return $this->getParams;
    }

    public function retrievePostParams(string | null $key = null)
    {
        if (is_string($key))
            return $this->postParams[$key];

        return $this->postParams;
    }
}
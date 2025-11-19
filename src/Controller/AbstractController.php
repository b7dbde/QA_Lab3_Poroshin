<?php

namespace App\Controller;

use App\Core\Config;
use App\Core\Container;
use App\Core\Request;

abstract class AbstractController
{
    public function __construct(
        protected Container $container,
        protected Request $request,
    )
    {}
    
    protected function view(string $path, array $data = [])
    {
        ob_start();
        extract($data);
        require '../' . $this->container->get(Config::class)->get('views_path') . '/' . $path . '.php';
        return ob_get_clean();
    }
}
<?php

use App\Core\Config;

function getConfig()
{
    return Config::getInstance();
}

function getStylesPath()
{
    $staticPath = getConfig()->get('static_route');

    if (!is_string($staticPath)) {
        throw new \RuntimeException('Unexpected static_path type');
    }

    $stylesPath = getConfig()->get('host') . '/' . $staticPath . '/' . 'styles.css';

    return $stylesPath;
}
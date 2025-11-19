<?php

use App\Core\Router;

test('it accepts a route without slash in the end', function () {
    $router = new Router([
        '/events/' => ['EventController', 'index'],
    ]);

    // no slash in the end
    $route = $router->resolve('/events');

    expect($route)->toBe([
        'class'  => 'EventController',
        'method' => 'index',
        'params' => [],
    ]);
});

test('it correctly retrieving path parameters', function () {
    $router = new Router([
        '#^/events/(\d+)/$#' => ['EventController', 'show'],
    ]);

    $route = $router->resolve('/events/42');

    expect($route['class'])->toBe('EventController')
        ->and($route['method'])->toBe('show')
        ->and($route['params'])->toBe(['42']);
});

test('it throws an exception when couldnt find match', function () {
    $router = new Router([
        '/events/'           => ['EventController', 'index'],
        '#^/events/(\d+)/$#' => ['EventController', 'show'],
    ]);

    $router->resolve('/unknown');
})->throws(RuntimeException::class);

test('it returns empty params for exact matches', function () {
    $router = new Router([
        '/about/' => ['PageController', 'about'],
    ]);

    $route = $router->resolve('/about/');

    expect($route['params'])->toBe([]);
});

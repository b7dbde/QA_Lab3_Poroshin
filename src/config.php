<?php

return [
    'static_route' => "static",
    'views_path' => "src/View",
    'host' => 'http://tst.localhost',
    'routes' => [
        '/'                             => [App\Controller\HomeController::class, 'index'],
        '#^/events/(\d+)/$#'            => [App\Controller\EventsController::class, 'show'],
        '#^/events/$#'                  => [App\Controller\EventsController::class, 'index'],
        '#^/buyout/(\d+)/process/$#'    => [App\Controller\BuyoutController::class, 'buy'],
        '#^/buyout/(\d+)/$#'            => [App\Controller\BuyoutController::class, 'show'],
    ],
    'db' => [
        'host' => 'localhost',
        'dbname' => 'ticketsdb',
        'user' => 'ticketsuser',
        'password' => 'ticketspassword',
    ]
    // проект учебный – пусть креды лежат в открытом виде
];
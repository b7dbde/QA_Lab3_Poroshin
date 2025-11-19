<?php

use App\Core\Application;
use App\Core\Config;
use App\Core\Router;
use App\Core\Container;
use App\Repository\PdoCategoryRepository;
use App\Repository\PdoEventRepository;
use App\Repository\PdoTransactionRepository;
use App\Service\PurchaseService;

$config = Config::getInstance();
$application = new Application();
$container = new Container();

$container->singleton(Config::class, function () use ($config) {
    return $config;
});

$container->singleton('pdo', function (Container $c) {
    $config = $c->get(Config::class);
    $db = $config->get('db');

    $dsn = sprintf(
        'pgsql:host=%s;dbname=%s',
        $db['host'],
        $db['dbname']
    );

    return new PDO($dsn, $db['user'], $db['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
});

$container->bind('event_repository', function (Container $c) {
    $pdo = $c->get('pdo');
    return new PdoEventRepository($pdo);
});

$container->bind('category_repository', function (Container $c) {
    $pdo = $c->get('pdo');
    return new PdoCategoryRepository($pdo);
});

$container->bind('transaction_repository', function (Container $c) {
    $pdo = $c->get('pdo');
    return new PdoTransactionRepository($pdo);
});

$container->bind('purchase_service', function (Container $c) {
    return new PurchaseService(
        $c->get('event_repository'),
        $c->get('transaction_repository'),
    );
});

$application->setRouter(
    new Router($config->get('routes'))
);

$application->setContainer(
    $container
);

return $application;
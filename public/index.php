<?php

use App\Core\Request;

require "../vendor/autoload.php";

$application = require "../src/bootstrap.php";

$request = new Request();

$application->handleRequest($request);
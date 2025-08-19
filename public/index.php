<?php


$app = require_once __DIR__ . '/../app/bootstrap.php';

use App\Controllers\PageController;


$controller = new PageController($app['modelRepository'], $app['viewRenderer']);


$controller->showPage();

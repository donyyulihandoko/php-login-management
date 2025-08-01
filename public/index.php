<?php
require_once __DIR__ . "/../vendor/autoload.php";

use App\App\Router;
use App\Controller\HomeController;
use App\Controller\ProductController;
use App\Middleware\AuthMiddleware;

Router::add("GET", "/", HomeController::class, 'index');


Router::run();

<?php
require_once __DIR__ . "/../vendor/autoload.php";

use App\App\Router;
use App\Config\Database;
use App\Controller\HomeController;
use App\Controller\UserController;

Database::getConnection('prod');

// Routing Home
Router::add("GET", "/", HomeController::class, 'index');

// Routing User
Router::add('GET', '/users/register', UserController::class, 'register');
Router::add('POST', '/users/register', UserController::class, 'postRegister');


Router::run();

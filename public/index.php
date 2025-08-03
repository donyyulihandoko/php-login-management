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
Router::add('GET', '/users/login', UserController::class, 'login');
Router::add('POST', '/users/login', UserController::class, 'postLogin');
Router::add('GET', '/users/logout', UserController::class, 'logout');



Router::run();

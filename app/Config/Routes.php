<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// default
$routes->get('/', 'Home::index');

// API
$routes->group('', function ($routes) {
    $routes->get('user', 'UserController::index');
    $routes->get('user/(:num)', 'UserController::show/$1');
    $routes->post('user', 'UserController::create');

    $routes->get('post', 'PostController::index');
    $routes->get('post/(:num)', 'PostController::show/$1');
    $routes->post('post', 'PostController::create');
});

// frontend route
$routes->get('forum', 'ForumController::index');
$routes->get('forum/post/(:num)', 'ForumController::show/$1');

// create post (login required)
$routes->group('forum', ['filter' => 'auth'], function ($routes) {
    $routes->get('create', 'ForumController::create');
    $routes->post('create', 'ForumController::store');
});

// edit & delete
$routes->group('forum', ['filter' => ['auth', 'owner']], function ($routes) {
    $routes->get('edit/(:num)', 'ForumController::edit/$1');
    $routes->post('edit/(:num)', 'ForumController::update/$1');
    $routes->post('delete/(:num)', 'ForumController::delete/$1');
});

// admin privilege
$routes->group('forum/admin', ['filter' => ['auth', 'admin']], function ($routes) {
    $routes->post('delete/(:num)', 'ForumController::adminDelete/$1');
    $routes->post('restore/(:num)', 'ForumController::restore/$1');
});

// auth
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::loginPost');

$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::registerPost');

$routes->get('logout', 'AuthController::logout');

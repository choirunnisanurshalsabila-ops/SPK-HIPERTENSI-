<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'HomeController::index');
// Auth (tidak perlu filter)
$routes->get('/login', 'LoginController::index');
$routes->post('/login/auth', 'LoginController::auth');
$routes->get('/logout', 'LoginController::logout');


$routes->get('/statistik', 'StatistikController::index');
// Semua route berikut hanya untuk admin
$routes->group('', ['filter' => 'role:admin'], function ($routes) {

    $routes->get('/dashboard', 'DashboardController::index');

    // Desa
    $routes->get('/desa', 'DesaController::index');
    $routes->get('/desa/create', 'DesaController::create');
    $routes->post('/desa/store', 'DesaController::store');
    $routes->get('/desa/edit/(:num)', 'DesaController::edit/$1');
    $routes->post('/desa/update/(:num)', 'DesaController::update/$1');
    $routes->get('/desa/delete/(:num)', 'DesaController::delete/$1');

    // Users
    $routes->get('/users', 'UserController::index');
    $routes->get('/users/create', 'UserController::create');
    $routes->post('/users/store', 'UserController::store');
    $routes->get('/users/edit/(:num)', 'UserController::edit/$1');
    $routes->post('/users/update/(:num)', 'UserController::update/$1');
    $routes->get('/users/delete/(:num)', 'UserController::delete/$1');

    // Data Kesehatan Desa
    $routes->get('/kesehatan', 'DataKesehatanDesaController::index');
    $routes->get('/kesehatan/create', 'DataKesehatanDesaController::create');
    $routes->post('/kesehatan/store', 'DataKesehatanDesaController::store');
    $routes->get('/kesehatan/edit/(:num)', 'DataKesehatanDesaController::edit/$1');
    $routes->post('/kesehatan/update/(:num)', 'DataKesehatanDesaController::update/$1');
    $routes->get('/kesehatan/delete/(:num)', 'DataKesehatanDesaController::delete/$1');

    // Ahp
    $routes->get('/ahp', 'AhpController::index');

    // Rangking
    $routes->get('rangking', 'RangkingController::index');
    $routes->get('/rangking/print', 'RangkingController::print');
});
$routes->group('', ['filter' => 'role:pj'], function ($routes) {
    $routes->get('/dashboard-pj', 'DashboardPjController::index');
    $routes->get('rangking-pj', 'RangkingPjController::index');
    $routes->get('/rangking-pj/print', 'RangkingPjController::print');
});

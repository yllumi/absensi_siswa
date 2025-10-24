<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Redirect root to /absensi
$routes->get('/', 'AbsensiController::index');

// Absensi Routes
$routes->group('absensi', function($routes) {
    $routes->get('/', 'AbsensiController::index');
    $routes->get('create', 'AbsensiController::create');
    $routes->post('/', 'AbsensiController::store');
    $routes->get('(:num)', 'AbsensiController::show/$1');
    $routes->get('(:num)/edit', 'AbsensiController::edit/$1');
    $routes->put('(:num)', 'AbsensiController::update/$1');
    $routes->delete('(:num)/delete', 'AbsensiController::delete/$1');
    $routes->get('summary', 'AbsensiController::summary');
    $routes->get('bulk-create', 'AbsensiController::bulkCreate');
    $routes->post('bulk-store', 'AbsensiController::bulkStore');
});

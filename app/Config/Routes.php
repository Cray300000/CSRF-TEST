<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/', 'FormController::index');
$routes->get('/form', 'FormController::index');
$routes->post('/submit', 'FormController::submit');  // ← this must exist
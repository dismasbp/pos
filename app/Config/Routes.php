<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Transaksi::index');
$routes->post('transaksi/create', 'Transaksi::create');
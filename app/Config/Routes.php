<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Pegawai::index');
$routes->get('pegawai', 'Pegawai::index');
$routes->post('pegawai/simpan', 'Pegawai::simpan');
$routes->post('pegawai/update', 'Pegawai::update');
$routes->delete('pegawai/hapus/(:num)', 'Pegawai::hapus/$1');
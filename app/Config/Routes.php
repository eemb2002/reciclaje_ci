<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('login', 'Auth::login');
$routes->post('auth/doLogin', 'Auth::doLogin');
$routes->get('logout', 'Auth::logout');
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'authGuard']);


$routes->group('clientes', ['filter' => 'authGuard'], function($routes){
    $routes->get('/', 'Clientes::index');           // /clientes
    $routes->get('create', 'Clientes::create');     // /clientes/create
    $routes->post('store', 'Clientes::store');      // /clientes/store
    $routes->get('edit/(:num)', 'Clientes::edit/$1');  // /clientes/edit/{id}
    $routes->post('update/(:num)', 'Clientes::update/$1'); // /clientes/update/{id}
    $routes->get('delete/(:num)', 'Clientes::delete/$1');  // /clientes/delete/{id}
});

$routes->group('materiales', ['filter' => 'authGuard'], function($routes){
    $routes->get('/', 'Materiales::index');
    $routes->get('create', 'Materiales::create');
    $routes->post('store', 'Materiales::store');
    $routes->get('edit/(:num)', 'Materiales::edit/$1');
    $routes->post('update/(:num)', 'Materiales::update/$1');
    $routes->get('delete/(:num)', 'Materiales::delete/$1');
});

// Proveedores
$routes->group('proveedores', ['filter' => 'authGuard'], function($routes){
    $routes->get('/', 'Proveedores::index');
    $routes->get('create', 'Proveedores::create');
    $routes->post('store', 'Proveedores::store');
    $routes->get('edit/(:num)', 'Proveedores::edit/$1');
    $routes->post('update/(:num)', 'Proveedores::update/$1');
    $routes->get('delete/(:num)', 'Proveedores::delete/$1');
});

// Centros
$routes->group('centros', ['filter' => 'authGuard'], function($routes){
    $routes->get('/', 'Centros::index');
    $routes->get('create', 'Centros::create');
    $routes->post('store', 'Centros::store');
    $routes->get('edit/(:num)', 'Centros::edit/$1');
    $routes->post('update/(:num)', 'Centros::update/$1');
    $routes->get('delete/(:num)', 'Centros::delete/$1');
});

// Transportes
$routes->group('transportes', ['filter' => 'authGuard'], function($routes){
    $routes->get('/', 'Transportes::index');
    $routes->get('create', 'Transportes::create');
    $routes->post('store', 'Transportes::store');
    $routes->get('edit/(:num)', 'Transportes::edit/$1');
    $routes->post('update/(:num)', 'Transportes::update/$1');
    $routes->get('delete/(:num)', 'Transportes::delete/$1');
});

// Empelados
$routes->group('empleados', ['filter' => 'authGuard'], function($routes){
    $routes->get('/', 'Empleados::index');
    $routes->get('create', 'Empleados::create');
    $routes->post('store', 'Empleados::store');
    $routes->get('edit/(:num)', 'Empleados::edit/$1');
    $routes->post('update/(:num)', 'Empleados::update/$1');
    $routes->get('delete/(:num)', 'Empleados::delete/$1');
    });

    $routes->group('recolecciones', ['filter' => 'authGuard'], function($routes) {
    $routes->get('/', 'Recolecciones::index');
    $routes->get('create', 'Recolecciones::create');
    $routes->post('store', 'Recolecciones::store');
    $routes->get('edit/(:num)', 'Recolecciones::edit/$1');
    $routes->post('update/(:num)', 'Recolecciones::update/$1');
    $routes->get('delete/(:num)', 'Recolecciones::delete/$1');
});

$routes->group('pagos', ['filter' => 'authGuard'], function($routes) {
    $routes->get('/', 'Pagos::index');
    $routes->get('create', 'Pagos::create');
    $routes->post('store', 'Pagos::store');
    $routes->get('edit/(:num)', 'Pagos::edit/$1');
    $routes->post('update/(:num)', 'Pagos::update/$1');
    $routes->get('delete/(:num)', 'Pagos::delete/$1');
});

$routes->group('usuarios', ['filter' => 'authGuard'], function($routes) {
    $routes->get('/', 'Usuarios::index');
    $routes->get('create', 'Usuarios::create');
    $routes->post('store', 'Usuarios::store');
    $routes->get('edit/(:num)', 'Usuarios::edit/$1');
    $routes->post('update/(:num)', 'Usuarios::update/$1');
    $routes->get('delete/(:num)', 'Usuarios::delete/$1');
});
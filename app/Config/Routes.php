<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Ruta principal
$routes->get('/', function () {
    return view('Auth/home');
});

// 1. RUTAS DE AUTENTICACIÓN DE USUARIO

// 1.1 Mostrar el formulario de registro
$routes->get('/register', 'Auth::register');
// 1.2 Procesar el formulario de registro
$routes->post('/register', 'Auth::processRegister');
// 1.3 Mostrar el formulario de inicio de sesión
$routes->get('/login', 'Auth::login');
// 1.4 Procesar el formulario de inicio de sesión
$routes->post('/login', 'Auth::processLogin');
// 1.5 Cerrar sesión
$routes->get('/logout', 'Auth::logout');

$routes->get('productos/editar/(:num)', 'Productos::editar/$1');
$routes->post('productos/actualizar/(:num)', 'Productos::actualizar/$1');
$routes->post('productos/eliminar/(:num)', 'Productos::eliminar/$1');
$routes->get('prueba-bd', 'PruebaBD::index');
$routes->get('productos', 'Productos::index');
$routes->get('productos/crear', 'Productos::crear');
$routes->post('productos/guardar', 'Productos::guardar');
$routes->post(
    'carrito/agregar/(:num)',
    'Productos::agregarAlCarrito/$1'
);
$routes->get('carrito', 'Productos::verCarrito');
$routes->post('carrito/aumentar/(:num)', 'Productos::aumentarCantidad/$1');

$routes->post('carrito/disminuir/(:num)', 'Productos::disminuirCantidad/$1');


$routes->get('mysterybox', function () {
    return view('mistery box/index');
});
$routes->post('carrito/aumentar/(:num)', 'Productos::aumentarCantidad/$1');
$routes->post('carrito/disminuir/(:num)', 'Productos::disminuirCantidad/$1');

$routes->get('/admin', 'Admin::index');
$routes->post('/admin/productos/guardar', 'Admin::guardar');
$routes->get('/admin/editar/(:num)', 'Admin::editar/$1');
$routes->post('/admin/actualizar/(:num)', 'Admin::actualizar/$1');
$routes->get('/admin', 'Admin::index');
$routes->post('/admin/productos/guardar', 'Admin::guardar');

$routes->get('/admin/editar/(:num)', 'Admin::editar/$1');
$routes->post('/admin/actualizar/(:num)', 'Admin::actualizar/$1');
$routes->post('/admin/eliminar/(:num)', 'Admin::eliminar/$1');
$routes->get('pago/mysterybox', 'Pago::mysterybox');
$routes->get('pago/exito', 'Pago::exito');
$routes->get('pago/pendiente', 'Pago::pendiente');
$routes->get('pago/error', 'Pago::error');
$routes->get('checkout', 'Checkout::index');
$routes->post('checkout/procesar', 'Checkout::procesar');
$routes->post('pagos/webhook', 'Checkout::webhook');
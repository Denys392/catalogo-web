<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('catalogo', function($routes) {
    $routes->get('/', 'Catalogo::index');
    $routes->get('vestido/(:num)', 'Catalogo::detalle/$1');
    $routes->get('categoria/(:segment)', 'Catalogo::categoria/$1');
});


$routes->group('contacto', function($routes) {
    $routes->get('/', 'Contacto::index');
    $routes->get('whatsapp/vestido/(:num)', 'Contacto::whatsappVestido/$1');
    $routes->post('whatsapp/general', 'Contacto::whatsappGeneral');
});

$routes->get('api/vestidos/search', 'Api::vestidosSearch');
$routes->get('nosotros', 'Nosotros::index');

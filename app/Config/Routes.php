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


// ============================================
// PANEL DE USUARIO (prefijo /user)
// ============================================
$routes->group('user', ['namespace' => 'App\Controllers', 'filter' => 'session'], function($routes) {
    
    // ============================================
    // DASHBOARD / INICIO
    // ============================================
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('/', 'Admin\Dashboard::index');
    
    // ============================================
    // PERFIL (los usuarios)
    // ============================================
    
    $routes->get('perfil', 'Admin\Perfil::index');
    $routes->post('perfil/actualizar', 'Admin\Perfil::actualizar');
    $routes->post('perfil/cambiar-password', 'Admin\Perfil::cambiarPassword');
    
    // ============================================
    // GESTIÓN DE VESTIDOS
    // ============================================
    $routes->group('vestidos', ['filter' => 'permisos:vestido.panel'], function($routes) {
        $routes->get('/', 'Admin\Vestidos::index');
        $routes->get('crear', 'Admin\Vestidos::crear', ['filter' => 'permisos: vestido.crear']);
        $routes->post('guardar', 'Admin\Vestidos::guardar', ['filter' => 'permisos:vestido.crear']);
        $routes->get('editar/(:num)', 'Admin\Vestidos::editar/$1', ['filter' => 'permisos:vestido.editar']);
        $routes->post('actualizar/(:num)', 'Admin\Vestidos::actualizar/$1', ['filter' => 'permisos:vestido.editar']);
        $routes->post('eliminar/(:num)', 'Admin\Vestidos::eliminar/$1', ['filter' => 'permisos:vestido.eliminar']);
        $routes->get('imagenes/(:num)', 'Admin\Vestidos::imagenes/$1', ['filter' => 'permisos:vestido.cambiar_imagen']);
        $routes->post('subir-imagenes', 'Admin\Vestidos::subirImagenes', ['filter' => 'permisos:vestido.cambiar_imagen']);
        $routes->post('eliminar-imagen', 'Admin\Vestidos::eliminarImagen', ['filter' => 'permisos:vestido.cambiar_imagen']);
        $routes->post('actualizar-orden-imagenes', 'Admin\Vestidos::actualizarOrdenImagenes', ['filter' => 'permisos:vestido.cambiar_imagen']);
        $routes->post('cambiar-estado/(:num)', 'Admin\Vestidos::cambiarEstado/$1', ['filter' => 'permisos:vestido.cambiar_estado']);
    });
    
    // ============================================
    // GESTIÓN DE CATEGORÍAS
    // ============================================
    $routes->group('categorias', ['filter' => 'permisos:categoria.panel'], function($routes) {
        $routes->get('/', 'Admin\Categorias::index');
        $routes->get('crear', 'Admin\Categorias::crear', ['filter' => 'permisos:categoria.crear']);
        $routes->post('guardar', 'Admin\Categorias::guardar', ['filter' => 'permisos:categoria.crear']);
        $routes->get('editar/(:num)', 'Admin\Categorias::editar/$1', ['filter' => 'permisos:categoria.editar']);
        $routes->post('actualizar/(:num)', 'Admin\Categorias::actualizar/$1', ['filter' => 'permisos: categoria.editar']);
        $routes->post('eliminar/(:num)', 'Admin\Categorias::eliminar/$1', ['filter' => 'permisos: categoria.eliminar']);
    });
    
    // ============================================
    // GESTIÓN DE COLORES
    // ============================================
    $routes->group('colores', ['filter' => 'permisos: color.panel'], function($routes) {
        $routes->get('/', 'Admin\Colores::index');
        $routes->get('crear', 'Admin\Colores::crear', ['filter' => 'permisos:color.crear']);
        $routes->post('guardar', 'Admin\Colores::guardar', ['filter' => 'permisos:color.crear']);
        $routes->get('editar/(:num)', 'Admin\Colores::editar/$1', ['filter' => 'permisos:color.editar']);
        $routes->post('actualizar/(:num)', 'Admin\Colores::actualizar/$1', ['filter' => 'permisos:color.editar']);
        $routes->post('eliminar/(:num)', 'Admin\Colores::eliminar/$1', ['filter' => 'permisos:color.eliminar']);
    });
    
    // ============================================
    // GESTIÓN DE TALLAS
    // ============================================
    $routes->group('tallas', ['filter' => 'permisos:talla.panel'], function($routes) {
        $routes->get('/', 'Admin\Tallas::index');
        $routes->get('crear', 'Admin\Tallas::crear', ['filter' => 'permisos:talla.crear']);
        $routes->post('guardar', 'Admin\Tallas::guardar', ['filter' => 'permisos:talla.crear']);
        $routes->get('editar/(:num)', 'Admin\Tallas::editar/$1', ['filter' => 'permisos:talla.editar']);
        $routes->post('actualizar/(:num)', 'Admin\Tallas::actualizar/$1', ['filter' => 'permisos:talla.editar']);
        $routes->post('eliminar/(:num)', 'Admin\Tallas::eliminar/$1', ['filter' => 'permisos:talla.eliminar']);
    });
    
    // ============================================
    // GESTIÓN DE CATEGORÍAS
    // ============================================
    $routes->group('categorias', ['filter' => 'permisos:categoria.panel'], function($routes) {
        $routes->get('/', 'Admin\Categorias::index');
        $routes->get('crear', 'Admin\Categorias::crear', ['filter' => 'permisos:categoria.crear']);
        $routes->post('guardar', 'Admin\Categorias::guardar', ['filter' => 'permisos:categoria.crear']);
        $routes->get('editar/(:num)', 'Admin\Categorias::editar/$1', ['filter' => 'permisos:categoria.editar']);
        $routes->post('actualizar/(:num)', 'Admin\Categorias::actualizar/$1', ['filter' => 'permisos:categoria.editar']);
        $routes->post('eliminar/(:num)', 'Admin\Categorias::eliminar/$1', ['filter' => 'permisos:categoria.eliminar']);
    });
    
    // ============================================
    // GESTIÓN DE USUARIOS (solo dueño/dev)
    // ============================================
    $routes->group('usuarios', ['filter' => 'permisos:usuario.panel'], function($routes) {
        $routes->get('/', 'Admin\Usuarios::index');
        $routes->get('crear', 'Admin\Usuarios::crear', ['filter' => 'permisos: usuario.crear']);
        $routes->post('guardar', 'Admin\Usuarios::guardar', ['filter' => 'permisos: usuario.crear']);
        $routes->post('obtener-permisos-roles', 'Admin\Usuarios::obtenerPermisosPorRoles');
        $routes->post('obtener-permisos-usuario', 'Admin\Usuarios::obtenerPermisosUsuario');
        $routes->get('ver/(:num)', 'Admin\Usuarios::ver/$1');
        $routes->get('editar/(:num)', 'Admin\Usuarios::editar/$1');
        $routes->post('actualizar/(:num)', 'Admin\Usuarios::actualizar/$1');
        $routes->post('cambiar-estado/(:num)', 'Admin\Usuarios::cambiarEstado/$1');
        $routes->get('roles/(:num)', 'Admin\Usuarios::gestionarRoles/$1');
        $routes->post('actualizar-roles/(:num)', 'Admin\Usuarios::actualizarRoles/$1');
        $routes->get('permisos/(:num)', 'Admin\Usuarios::gestionarPermisos/$1');
        $routes->post('actualizar-permisos/(:num)', 'Admin\Usuarios::actualizarPermisos/$1');
    });
    
    // ============================================
    // CONFIGURACIÓN (solo dueño/dev)
    // ============================================
    $routes->group('configuracion', ['filter' => 'permisos:sistema.panel'], function($routes) {
        $routes->get('/', 'Admin\Configuracion::index');
        $routes->get('roles', 'Admin\Roles::index');
        $routes->get('roles/editar/(:num)', 'Admin\Roles::editar/$1');
        $routes->post('roles/actualizar-permisos/(: num)', 'Admin\Roles::actualizarPermisos/$1');
    });
});

// ============================================
// RUTAS DE AUTENTICACIÓN PERSONALIZADAS
// ============================================
// Sobrescribir la ruta de login para usar nuestro controlador con throttling
$routes->get('login', '\App\Controllers\Auth\LoginController::loginView', ['as' => 'login']);
$routes->post('login', '\App\Controllers\Auth\LoginController::loginAction', ['filter' => 'login-throttle']);
$routes->get('login/check-lock', '\App\Controllers\Auth\LoginController::checkLockStatus');

service('auth')->routes($routes);

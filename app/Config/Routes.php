<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ===============================
// CONFIGURACIÓN BASE
// ===============================
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Login');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

// ===============================
// LOGIN Y AUTENTICACIÓN
// ===============================
$routes->get('/', 'Login::index');
$routes->get('login', 'Login::index');
$routes->post('login/authenticate', 'Login::authenticate');
$routes->get('logout', 'Login::logout');

// ===============================
// DASHBOARD ADMINISTRADOR
// ===============================
$routes->get('admin', 'Admin::index');

// ===============================
// CRUD DE USUARIOS (Administrador)
// ===============================
$routes->group('usuarios', function ($routes) {
    $routes->get('/', 'Usuarios::index');
    $routes->get('crear', 'Usuarios::crear');
    $routes->post('guardar', 'Usuarios::guardar');
    $routes->get('editar/(:num)', 'Usuarios::editar/$1');
    $routes->post('actualizar/(:num)', 'Usuarios::actualizar/$1');
    $routes->get('eliminar/(:num)', 'Usuarios::eliminar/$1');
});

// ===============================
// CRUD DE TÉCNICOS (Administrador)
// ===============================
$routes->group('admin/tecnicos', function ($routes) {
    $routes->get('/', 'Tecnicos::index');
    $routes->get('crear', 'Tecnicos::crear');
    $routes->post('guardar', 'Tecnicos::guardar');
    $routes->get('editar/(:num)', 'Tecnicos::editar/$1');
    $routes->post('actualizar/(:num)', 'Tecnicos::actualizar/$1');
    $routes->get('eliminar/(:num)', 'Tecnicos::eliminar/$1');
});

// ===============================
// PANEL DEL TÉCNICO (ROL TÉCNICO)
// ===============================
$routes->get('tecnico', 'Tecnico::index');
$routes->get('tecnico/perfil', 'Tecnico::perfil');
$routes->get('tecnico/visitas', 'Tecnico::visitas');
$routes->post('tecnico/visitas/estado/(:num)', 'Tecnico::actualizarEstado/$1');
$routes->get('tecnico/reportes', 'Tecnico::reportes');
$routes->get('tecnico/soporte', 'Tecnico::soporte');

// ===============================
// CRÉDITOS DEL SISTEMA
// ===============================
$routes->get('creditos', 'Creditos::index');

// ===============================
// MENSAJE DE ERROR 404 PERSONALIZADO
// ===============================
$routes->set404Override(function() {
    echo view('errors/html/error_404');
});

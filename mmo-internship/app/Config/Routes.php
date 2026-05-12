<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');

// Auth Routes
$routes->get('auth/login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('auth/logout', 'AuthController::logout');

// Protected Routes (CMS Panel)
$routes->group('mmo-internship', ['filter' => 'auth'], static function ($routes) {
    // Dashboard
    $routes->get('dashboard', '\App\Controllers\DashboardController::index');

    // Profile
    $routes->get('profile', '\App\Controllers\ProfileController::index');
    $routes->post('profile/update', '\App\Controllers\ProfileController::update');
    $routes->post('profile/update-password', '\App\Controllers\ProfileController::updatePassword');
    
    // Core Modules
    $routes->get('absensi', '\App\Controllers\AbsensiController::index');
    $routes->post('absensi/check-in', '\App\Controllers\AbsensiController::checkIn');
    $routes->post('absensi/check-out/(:segment)', '\App\Controllers\AbsensiController::checkOut/$1');
    $routes->post('absensi/approve/(:segment)', '\App\Controllers\AbsensiController::approve/$1');
    $routes->get('penugasan', '\App\Controllers\PenugasanController::index');
    $routes->post('penugasan/store', '\App\Controllers\PenugasanController::store');
    $routes->post('penugasan/submit', '\App\Controllers\PenugasanController::submit');
    $routes->post('penugasan/review/(:segment)', '\App\Controllers\PenugasanController::review/$1');
    $routes->get('penugasan/view-submissions/(:segment)', '\App\Controllers\PenugasanController::viewSubmissions/$1');
    $routes->get('logbook', '\App\Controllers\LogbookController::index');
    $routes->post('logbook/store', '\App\Controllers\LogbookController::store');
    $routes->post('logbook/review/(:segment)', '\App\Controllers\LogbookController::review/$1');
    $routes->get('logbook/detail/(:segment)', '\App\Controllers\LogbookController::detail/$1');
    $routes->post('logbook/delete/(:segment)', '\App\Controllers\LogbookController::delete/$1');
    
    // Notes Module
    $routes->get('catatan', '\App\Controllers\CatatanController::index');
    $routes->post('catatan/store', '\App\Controllers\CatatanController::store');
    $routes->post('catatan/delete/(:segment)', '\App\Controllers\CatatanController::delete/$1');
    $routes->post('catatan/toggle-pin/(:segment)', '\App\Controllers\CatatanController::togglePin/$1');
    
    // Other Modules
    $routes->get('pengumuman', '\App\Controllers\PengumumanController::index');
    $routes->post('pengumuman/store', '\App\Controllers\PengumumanController::store');
    $routes->post('pengumuman/delete/(:segment)', '\App\Controllers\PengumumanController::delete/$1');
    $routes->get('laporan', '\App\Controllers\LaporanController::index');
    $routes->post('laporan/export', '\App\Controllers\LaporanController::exportCSV');
    $routes->get('peserta', '\App\Controllers\PesertaController::index');
    $routes->get('peserta/detail/(:segment)', '\App\Controllers\PesertaController::detail/$1');
    
    // Role Management & Permissions
    $routes->group('role', function ($routes) {
        $routes->get('/', '\App\Controllers\RoleController::index');
        $routes->post('store', '\App\Controllers\RoleController::store'); 
        $routes->post('update/(:segment)', '\App\Controllers\RoleController::update/$1'); 
        $routes->post('delete/(:segment)', '\App\Controllers\RoleController::delete/$1'); 
        $routes->get('permission/(:segment)', '\App\Controllers\RoleController::permission/$1'); 
        $routes->post('save-permission/(:segment)', '\App\Controllers\RoleController::savePermission/$1'); 
    });
    
    // User Management
    $routes->group('user', function ($routes) {
        $routes->get('/', '\App\Controllers\UserController::index');
        $routes->post('store', '\App\Controllers\UserController::store'); 
        $routes->post('update/(:segment)', '\App\Controllers\UserController::update/$1'); 
        $routes->post('delete/(:segment)', '\App\Controllers\UserController::delete/$1'); 
    });
    
    // Menu Group Management
    $routes->group('menu-grup', function ($routes) {
        $routes->get('/', '\App\Controllers\MenuGroupController::index'); 
        $routes->post('store', '\App\Controllers\MenuGroupController::store'); 
        $routes->post('update/(:segment)', '\App\Controllers\MenuGroupController::update/$1'); 
        $routes->post('delete/(:segment)', '\App\Controllers\MenuGroupController::delete/$1'); 
    });

    // Menu Management
    $routes->group('menu', function ($routes) {
        $routes->get('/', '\App\Controllers\MenuController::index'); 
        $routes->post('store', '\App\Controllers\MenuController::store'); 
        $routes->post('update/(:segment)', '\App\Controllers\MenuController::update/$1'); 
        $routes->post('delete/(:segment)', '\App\Controllers\MenuController::delete/$1');
        $routes->get('sidebar', '\App\Controllers\MenuController::getSidebar');
    });

    // Notifications AJAX
    $routes->group('notifications', function ($routes) {
        $routes->get('unread-count', '\App\Controllers\NotificationController::getUnreadCount');
        $routes->get('list', '\App\Controllers\NotificationController::getList');
        $routes->post('mark-read/(:segment)', '\App\Controllers\NotificationController::markAsRead/$1');
        $routes->post('mark-all-read', '\App\Controllers\NotificationController::markAllAsRead');
    });
});

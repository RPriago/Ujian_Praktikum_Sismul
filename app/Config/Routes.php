<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::index');

// Rute untuk memproses login dan logout
$routes->post('/auth/process', 'Auth::process');
$routes->get('/logout', 'Auth::logout');

$routes->get('/setup-admin', function () {
    $adminModel = new \App\Models\AdminModel();

    // Menghapus data admin yang lama agar tidak dobel
    $adminModel->truncate();

    // Membuat ulang admin dengan password_hash asli dari PHP kamu
    $adminModel->insert([
        'username' => 'admin',
        'password' => password_hash('admin123', PASSWORD_DEFAULT)
    ]);

    return 'Akun admin123 berhasil di-reset! Silakan kembali ke <a href="/">Halaman Login</a>';
});

// Rute untuk dashboard, dilindungi oleh filter authGuard
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'authGuard']);

// Rute untuk CRUD Lapangan
$routes->group('lapangan', ['filter' => 'authGuard'], function ($routes) {
    $routes->get('/', 'Lapangan::index');
    $routes->get('create', 'Lapangan::create');
    $routes->post('store', 'Lapangan::store');
    $routes->get('edit/(:num)', 'Lapangan::edit/$1');
    $routes->post('update/(:num)', 'Lapangan::update/$1');
    $routes->get('delete/(:num)', 'Lapangan::delete/$1');
});

$routes->group('sewa', ['filter' => 'authGuard'], function ($routes) {
    $routes->get('create', 'Sewa::create');
    $routes->post('store', 'Sewa::store');
    $routes->get('selesaikan/(:num)', 'Sewa::selesaikan/$1');
});
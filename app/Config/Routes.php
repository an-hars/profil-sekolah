<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false); 

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// --- RUTE PUBLIK ---
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('authenticate', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');
$routes->get('register', 'Auth::register'); 
$routes->post('register', 'Auth::attemptRegister');


// --- RUTE USER (STUDENT) TERLINDUNGI ---
// PERUBAHAN DI SINI:
// Kita hapus group('/') yang terlalu luas
// dan terapkan filter langsung ke rute yang perlu dilindungi.

// Terapkan filter 'isLoggedIn' hanya ke dashboard user
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'isLoggedIn']); 
    
// Terapkan filter 'isLoggedIn' hanya ke grup 'student'
$routes->group('student', ['filter' => 'isLoggedIn'], function($routes){
    $routes->get('daily-input', 'Student\DailyInput::index'); 
    $routes->post('daily-input/submit', 'Student\DailyInput::submit');
});
// --- AKHIR PERUBAHAN ---


// ==============================================================
// === GRUP ADMIN ===
// ==============================================================

// --- 1. RUTE AUTH ADMIN (PUBLIK) ---
// Rute untuk login, logout, dan register admin harus ada DI ATAS
// grup yang dilindungi filter, agar tidak ter-redirect.
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    
    // Halaman Login
    $routes->get('login', 'AuthController::login', ['as' => 'admin.login']);
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->get('logout', 'AuthController::logout', ['as' => 'admin.logout']);

    // Halaman Register (jika admin bisa register)
    $routes->get('register', 'AuthController::register', ['as' => 'admin.register']);
    $routes->post('register', 'AuthController::attemptRegister');
});


// --- 2. RUTE ADMIN TERLINDUNGI (WAJIB LOGIN & ADMIN) ---
// Semua rute di dalam grup ini akan diwajibkan melewati filter
$routes->group('admin', [
    'namespace' => 'App\Controllers\Admin',
    'filter' => ['isLoggedIn', 'isAdmin'] // Filter diterapkan di sini
], function ($routes) {
    
    // Halaman Dashboard
    $routes->get('/', 'DashboardController::index', ['as' => 'admin.dashboard']);
    $routes->get('dashboard', 'DashboardController::index'); 

    // Report
    $routes->get('report/monthly', 'Admin\Report::monthlyReport');

    // --- Rute Events ---
    $routes->get('events', 'EventController::index', ['as' => 'admin.events.index']);
    $routes->get('events/new', 'EventController::new', ['as' => 'admin.events.new']);
    $routes->post('events/create', 'EventController::create', ['as' => 'admin.events.create']);
    $routes->get('events/edit/(:num)', 'EventController::edit/$1', ['as' => 'admin.events.edit']);
    $routes->put('events/update/(:num)', 'EventController::update/$1', ['as' => 'admin.events.update']);
    // --- PERBAIKAN DI SINI ---
    // Menghapus huruf 'S' yang salah ketik setelah 'as'
    $routes->delete('events/delete/(:num)', 'EventController::delete/$1', ['as' => 'admin.events.delete']);

    // --- Rute Teachers ---
    // (GET) Tampilkan daftar
    $routes->get('teachers', 'TeacherController::index', ['as' => 'admin.teachers.index']);
    // (GET) Tampilkan form tambah baru
    $routes->get('teachers/new', 'TeacherController::new', ['as' => 'admin.teachers.new']);
    // (POST) Simpan data baru
    $routes->post('teachers', 'TeacherController::create', ['as' => 'admin.teachers.create']);
    // (GET) Tampilkan form edit
    $routes->get('teachers/edit/(:num)', 'TeacherController::edit/$1', ['as' => 'admin.teachers.edit']);
    // (PUT/POST) Update data
    $routes->put('teachers/update/(:num)', 'TeacherController::update/$1', ['as' => 'admin.teachers.update']);
    $routes->post('teachers/update/(:num)', 'TeacherController::update/$1'); // Fallback
    // (DELETE) Hapus data
    $routes->delete('teachers/delete/(:num)', 'TeacherController::delete/$1', ['as' => 'admin.teachers.delete']);

    // (Tambahkan rute untuk Projects dan Faculties di sini nanti)

});


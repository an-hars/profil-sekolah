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
// KRITIS: Ubah ini menjadi 'false' agar semua rute harus didefinisikan secara eksplisit.
// Ini mencegah bypass filter melalui Auto-Routing.
$routes->setAutoRoute(false); 

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// Rute Home, harus tetap publik
$routes->get('/', 'Home::index');

// --- RUTE PUBLIK (Tidak perlu Login) ---
// Rute untuk proses Login, Autentikasi, dan Logout harus ada di luar filter
$routes->get('login', 'Auth::login');
$routes->post('authenticate', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');


// --- RUTE YANG MEMBUTUHKAN LOGIN (TERLINDUNGI) ---
// Semua rute di dalam grup ini akan diwajibkan melewati filter 'isLoggedIn'
$routes->group('/', ['filter' => 'isLoggedIn'], function ($routes) {
    
    // Rute Dashboard
    // DISARANKAN: Pisahkan Dashboard dari Controller Auth. Misal: 'Dashboard::index'
    $routes->get('dashboard', 'Dashboard::index'); 
    
    // Rute SISWA
    $routes->group('student', function($routes){
        // Pastikan nama Controller (DailyInput) cocok dengan nama file Controller di folder Student
        $routes->get('daily-input', 'Student\DailyInput::index'); 
        $routes->post('daily-input/submit', 'Student\DailyInput::submit');
        // Rute tanpa dash bisa dihapus jika Anda hanya menggunakan yang di atas
        $routes->get('dailyinput', 'Student\DailyInput::index'); 
        $routes->post('dailyinput/submit', 'Student\DailyInput::submit');
    });

    // Rute Default yang mengarah ke Dashboard setelah login
    $routes->get('/', 'Dashboard::index');
});

// Halaman Registrasi (GET: /register)
$routes->get('register', 'Auth::register'); 
// Proses Registrasi (POST: /register)
$routes->post('register', 'Auth::attemptRegister');

// --- RUTE YANG MEMBUTUHKAN HAK ADMIN ---
$routes->group('admin', ['filter' => ['isLoggedIn', 'isAdmin']], function($routes){
    // Tambahkan filter 'isLoggedIn' agar admin juga wajib login
    $routes->get('/', 'Admin\Home::index'); // Dashboard Admin
    $routes->get('report/monthly', 'Admin\Report::monthlyReport');
});

// ==============================================================
// === GRUP ADMIN UTAMA UNTUK KONTEN (EVENTS, TEACHERS, DLL.) ===
// ==============================================================
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    
    // --- Rute Events (Sudah Benar) ---
    $routes->get('events', 'EventController::index', ['as' => 'admin.events.index']);
    // CREATE (Tampilkan Form Baru)
    $routes->get('events/new', 'EventController::new', ['as' => 'admin.events.new']);
    // CREATE (Simpan Form Baru)
    $routes->post('events/create', 'EventController::create', ['as' => 'admin.events.create']);
    // UPDATE (Tampilkan Form Edit)
    $routes->get('events/edit/(:num)', 'EventController::edit/$1', ['as' => 'admin.events.edit']);
    // UPDATE (Simpan Form Edit)
    $routes->put('events/update/(:num)', 'EventController::update/$1', ['as' => 'admin.events.update']);
    // DELETE (Hapus Event)
    $routes->delete('events/delete/(:num)', 'EventController::delete/$1', ['as' => 'admin.events.delete']);

    // --- Rute Teachers (DIPINDAHKAN KE SINI) ---
    // Baris ini akan membuat rute /admin/teachers, /admin/teachers/new, dll.
    $routes->resource('teachers', [
        'controller' => 'TeacherController', // Tidak perlu 'Admin\' karena sudah ada di namespace grup
        'as' => 'admin.teachers'
    ]);
    
    // --- Rute Auth Admin ---
    // Halaman Login
    $routes->get('login', 'AuthController::login', ['as' => 'admin.login']);
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->get('logout', 'AuthController::logout', ['as' => 'admin.logout']);

    // TAMBAHKAN DUA BARIS INI:
    $routes->get('register', 'AuthController::register', ['as' => 'admin.register']);
    $routes->post('register', 'AuthController::attemptRegister');

    // Halaman Dashboard (yang dilindungi)
    $routes->get('dashboard', 'DashboardController::index', [
        'as' => 'admin.dashboard',
        'filter' => 'adminAuth' 
    ]);
});

// Rute $routes->resource('teachers', ...) yang sebelumnya ada di sini, sudah saya pindahkan ke dalam grup admin di atas.


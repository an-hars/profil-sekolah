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
$routes->setAutoRoute(false); // Tetap false, ini bagus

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
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'isLoggedIn']);

// Menambahkan 'namespace' secara eksplisit agar linter tidak bingung
$routes->group('student', [
	'namespace' => 'App\Controllers\Student',
	'filter'=> 'isLoggedIn'
], function($routes){
	// Karena namespace sudah di grup, kita HAPUS 'Student\' dari sini
	$routes->get('daily-input', 'DailyInput::index');
	$routes->post('daily-input/submit', 'DailyInput::submit');
	// --- RUTE BIODATA ---
	$routes->get('biodata', 'Biodata::index'); // Menampilkan form
	$routes->post('biodata/save', 'Biodata::save'); // Memproses form
	// --- AKHIR RUTE BIODATA ---
});


// ==============================================================
// === GRUP ADMIN UTAMA (DIGABUNGKAN & DIPERBAIKI) ===
// ==============================================================

// --- 1. RUTE AUTH ADMIN (DI LUAR FILTER) ---
// Rute login, logout, register admin TIDAK boleh pakai filter isLoggedIn/isAdmin
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
	$routes->get('login', 'AuthController::login', ['as' => 'admin.login']);
	$routes->post('login', 'AuthController::attemptLogin');
	$routes->get('logout', 'AuthController::logout', ['as' => 'admin.logout']);
	$routes->get('register', 'AuthController::register', ['as' => 'admin.register']); // Jika perlu
	$routes->post('register', 'AuthController::attemptRegister');
	// !!! PERBAIKAN PENTING: Rute 'admin/leaderboard_view' DIHAPUS dari grup ini
	// Karena ini bukan rute Auth, dan URL-nya tidak boleh diulang.
});


// --- 2. SEMUA RUTE ADMIN LAINNYA (WAJIB LOGIN & ADMIN) ---
// Filter 'isLoggedIn' dan 'isAdmin' diterapkan di SINI untuk seluruh grup
$routes->group('admin', [
	'namespace' => 'App\Controllers\Admin',
	'filter' => ['isLoggedIn', 'isAdmin'] // Pastikan filter ini ada dan benar
], static function ($routes) {

	// Dashboard Admin
	$routes->get('/', 'DashboardController::index', ['as' => 'admin.dashboard']);
	$routes->get('dashboard', 'DashboardController::index'); // Alias

	// !!! PERBAIKAN PENTING: MENAMBAHKAN RUTE YANG HILANG
	// Karena sudah di dalam grup 'admin', path-nya cukup 'leaderboard_view'
	
	// Asumsi Anda memiliki method 'leaderboardView' di AdminReport Controller

	// VITAL FIX: Rute untuk Laporan Leaderboard ICB adalah 'report'
	$routes->get('leaderboard_view', 'AdminReport::index', ['as' => 'admin.leaderboard_view']);
	 // --- FIX: Rute Users (Resource) untuk menangani admin/users ---
   $routes->resource('users', [
        'controller' => 'UserController', // Ini akan otomatis menunjuk ke App\Controllers\Admin\UserController
        'as'         => 'users'        // Ini akan memberi nama rute seperti 'admin.users.index', 'admin.users.show', dll.
    ]);

	// --- Rute Events (Manual) ---
	$routes->get('events', 'EventController::index', ['as' => 'admin.events.index']);
	$routes->get('events/new', 'EventController::new', ['as' => 'admin.events.new']);
	$routes->post('events/create', 'EventController::create', ['as' => 'admin.events.create']);
	$routes->get('events/edit/(:num)', 'EventController::edit/$1', ['as' => 'admin.events.edit']);
	$routes->put('events/update/(:num)', 'EventController::update/$1', ['as' => 'admin.events.update']);
	$routes->post('events/update/(:num)', 'EventController::update/$1'); // Fallback
	$routes->delete('events/delete/(:num)', 'EventController::delete/$1', ['as' => 'admin.events.delete']);

	// --- Rute Teachers (Resource) ---
	$routes->resource('teachers', [
		'controller' => 'TeacherController',
		'as' => 'admin.teachers'
	]);

	// --- Rute Projects (DEFINISI MANUAL) ---
	// (GET) Tampilkan daftar semua proyek
	$routes->get('projects', 'ProjectController::index', ['as' => 'admin.projects.index']);
	// (GET) Tampilkan form tambah baru
	$routes->get('projects/new', 'ProjectController::new', ['as' => 'admin.projects.new']);
	// (POST) Simpan data baru
	$routes->post('projects', 'ProjectController::create', ['as' => 'admin.projects.create']); // POST ke /projects (tanpa /new atau /create)
	// (GET) Tampilkan form edit
	$routes->get('projects/edit/(:num)', 'ProjectController::edit/$1', ['as' => 'admin.projects.edit']);
	// (PUT/POST) Update data
	$routes->put('projects/update/(:num)', 'ProjectController::update/$1', ['as' => 'admin.projects.update']);
	$routes->post('projects/update/(:num)', 'ProjectController::update/$1'); // Fallback jika browser/form tidak support PUT
	// (DELETE) Hapus data
	$routes->delete('projects/delete/(:num)', 'ProjectController::delete/$1', ['as' => 'admin.projects.delete']);
	// Hapus 'Admin\' karena sudah ada di dalam grup namespace
$routes->get('web-content', 'WebContentController::index');
$routes->post('web-content/update', 'WebContentController::update');
});

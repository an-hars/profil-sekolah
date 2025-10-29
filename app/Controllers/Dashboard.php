<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    // Controller ini menangani rute '/dashboard'
    // Filter 'isLoggedIn' yang terpasang di Routes.php akan memastikan 
    // pengguna sudah login sebelum method ini dieksekusi.
    public function index()
    {
        $data = [
            'title' => 'Dashboard Pengguna',
            // Data sesi diambil langsung dari session yang sudah di-set oleh Auth::attemptLogin
            'username' => session()->get('username'),
            'email' => session()->get('email')
        ];

        // Memuat view users/dashboard.php
        return view('users/dashboard', $data);
    }
}

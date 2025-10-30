<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

// --- BARU: Impor semua Model yang datanya ingin kamu tampilkan ---
// Sesuaikan nama Model ini jika berbeda di aplikasimu
use App\Models\EventModel;
use App\Models\FacultyModel;
use App\Models\TeacherModel;
use App\Models\ProjectModel;
// --- (Selesai bagian baru) ---

class Dashboard extends BaseController
{
    // Controller ini menangani rute '/dashboard'
    // Filter 'isLoggedIn' yang terpasang di Routes.php akan memastikan 
    // pengguna sudah login sebelum method ini dieksekusi.
    public function index()
    {
        // --- BARU: Buat "instance" atau objek dari setiap Model ---
        $eventModel = new EventModel();
        $facultyModel = new FacultyModel();
        $teacherModel = new TeacherModel();
        $projectModel = new ProjectModel();
        // --- (Selesai bagian baru) ---

        $data = [
            'title' => 'Dashboard Pengguna',
            // Data sesi diambil langsung dari session yang sudah di-set oleh Auth::attemptLogin
            'username' => session()->get('username'),
            'email' => session()->get('email'),

            // --- BARU: Ambil data dari database menggunakan Model ---
            // 'events' adalah nama variabel yang akan dikirim ke View
            // $eventModel->findAll() adalah perintah untuk mengambil semua data
            'events'    => $eventModel->findAll(),
            'faculties' => $facultyModel->findAll(),
            'teachers'  => $teacherModel->findAll(),
            'projects'  => $projectModel->findAll()
            // --- (Selesai bagian baru) ---
        ];

        // Memuat view users/dashboard.php
        // Sekarang, $data sudah berisi SEMUA data (dari session DAN database)
        return view('users/dashboard', $data);
    }
}

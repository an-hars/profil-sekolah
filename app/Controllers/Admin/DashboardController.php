<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StudentModel; // Tambahkan jika ingin menampilkan data siswa

class DashboardController extends BaseController
{
    /**
     * Menampilkan halaman dashboard admin.
     */
    public function index()
    {
        // Contoh: Memuat StudentModel (jika ingin menampilkan jumlah siswa)
        // $studentModel = new StudentModel();
        // $totalStudents = $studentModel->countAllResults();

        // Ambil data admin dari session (pastikan key-nya benar sesuai proses login admin)
        $adminUsername = session()->get('admin_username') ?? 'Admin'; // Default 'Admin' jika tidak ada
        $adminId = session()->get('admin_id'); // Contoh key lain

        $data = [
            'pageTitle' => 'Admin Dashboard', // Tambahkan judul halaman
            'username' => $adminUsername,
            // 'totalStudents' => $totalStudents, // Contoh data tambahan
        ];
        
        // Tampilkan view dashboard
        // Pastikan view 'admin/dashboard' ada
        return view('admin/dashboard', $data); 
    }
}

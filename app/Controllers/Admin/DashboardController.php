<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database; // Penting untuk koneksi database

class DashboardController extends BaseController
{
    /**
     * Menampilkan halaman dashboard admin.
     */
    public function index()
    {
        // 1. Hubungkan ke database
        $db = Database::connect();

        // 2. Siapkan data untuk view
        $data = [
            'pageTitle' => 'Admin Dashboard' // Menambahkan judul
        ];
        

        // 3. Ambil data dari database
        // (Pastikan nama tabel dan kolom di bawah ini sesuai dengan database Anda)

        // Contoh: Ambil total semua user
        // Asumsi: tabel 'users'
        try {
            $data['totalUsers'] = $db->table('users')->countAllResults();
        } catch (\Throwable $e) {
            log_message('error', '[Dashboard] ' . $e->getMessage());
            $data['totalUsers'] = 0; // Fallback jika error
        }

        // Contoh: Ambil jumlah event yang akan datang
        // Asumsi: tabel 'events' dengan kolom 'event_date'
        try {
            $data['upcomingEvents'] = $db->table('events')
                                        ->where('event_date >=', date('Y-m-d'))
                                        ->countAllResults();
        } catch (\Throwable $e) {
            log_message('error', '[Dashboard] ' . $e->getMessage());
            $data['upcomingEvents'] = 0; // Fallback
        }

        // Contoh: Ambil total skor ICB hari ini
        // Asumsi: tabel 'daily_inputs' dengan kolom 'total_score' dan 'created_at'
        try {
            $todayScore = $db->table('daily_inputs')
                             ->where('DATE(created_at)', date('Y-m-d'))
                             ->selectSum('total_score', 'total') // Alias 'total'
                             ->get()
                             ->getRow()
                             ->total;
            
            $data['todayScore'] = (int) $todayScore; // Jika tidak ada data (null), jadi 0

        } catch (\Throwable $e) {
            log_message('error', '[Dashboard] ' . $e->getMessage());
            $data['todayScore'] = 0; // Fallback
        }

        // 4. Muat view dan kirimkan datanya
        // Nama pengguna (username) akan kita panggil langsung di view
        return view('admin/dashboard', $data);
    }
}   
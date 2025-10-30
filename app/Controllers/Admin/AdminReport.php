<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ReportModel; // Kita akan buat Model ini

class AdminReport extends BaseController
{
    /**
     * Menampilkan halaman leaderboard (papan peringkat)
     */
    public function index()
    {
        $reportModel = new ReportModel();
        
        // 1. Dapatkan bulan dari URL (?month=YYYY-MM)
        // Jika tidak ada, gunakan bulan saat ini (misal: 2025-10)
        $selectedMonth = $this->request->getGet('month') ?? date('Y-m');
        
        // 2. Hitung tanggal awal dan akhir bulan yang dipilih
        // Ini adalah inti logikanya:
        
        // Tanggal Awal (selalu hari ke-01)
        $startDate = $selectedMonth . '-01'; 
        
        // Tanggal Akhir (gunakan 't' untuk 'total hari dalam bulan ini')
        // Ini secara otomatis tahu 28, 29, 30, atau 31 hari.
        $endDate = date('Y-m-t', strtotime($startDate)); 
        
        
        // 3. Siapkan data untuk dikirim ke View
        $data = [
            'title' => 'Laporan Akumulatif ICB',
            'selectedMonth' => $selectedMonth,
            'startDate' => $startDate,
            'endDate' => $endDate,
            
            // 4. Ambil data leaderboard dari Model
            // Kirim rentang tanggal yang sudah kita hitung
            'leaderboardData' => $reportModel->getLeaderboard($startDate, $endDate)
        ];
        
        // 5. Tampilkan View (halaman)
        // (Kita asumsikan Anda punya layout admin, jika tidak, ganti ke layout default)
        return view('admin/leaderboard_view', $data);
    }
}

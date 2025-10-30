<?php

// !!! INI ADALAH BARIS KRUSIAL YANG HARUS DIPASTIKAN BENAR !!!
namespace App\Controllers\Admin; 

use App\Controllers\BaseController;
use App\Models\ReportModel; 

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
        
        $startDate = $selectedMonth . '-01'; 
        $endDate = date('Y-m-t', strtotime($startDate)); 
        
        
        // 3. Siapkan data untuk dikirim ke View
        $data = [
            'title' => 'Laporan Akumulatif ICB',
            'selectedMonth' => $selectedMonth,
            'startDate' => $startDate,
            'endDate' => $endDate,
            
            // 4. Ambil data leaderboard dari Model
            'leaderboardData' => $reportModel->getLeaderboard($startDate, $endDate)
        ];
        
        // 5. Tampilkan View (halaman)
        return view('admin/leaderboard_view', $data);
    }
}

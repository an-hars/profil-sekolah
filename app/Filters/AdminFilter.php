<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. Dapatkan path saat ini (contoh: "admin/login" atau "admin/dashboard")
        // Bagian ini sebenarnya tidak diperlukan lagi karena Anda sudah
        // mengaturnya di Routes.php, tapi tidak apa-apa jika tetap ada.
        $currentPath = uri_string();
        $trimmedPath = rtrim($currentPath, '/');

        // 2. Pengecualian (Whitelist)
        // Ini adalah pengaman jika Anda salah menerapkan filter
        if (in_array($trimmedPath, ['admin/login', 'admin/register'])) {
            return; // Izinkan akses
        }

        // =====================================================================
        // === INI ADALAH PERBAIKAN UTAMANYA ===
        // =====================================================================
        //
        // Kita ubah dari 'isAdminLoggedIn' -> 'isLoggedIn'
        // Kita ubah dari 'admin_role' -> 'role'
        //
        // Sesuaikan dengan kunci yang Anda atur di AuthController.php
        
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            
            // Arahkan ke halaman login ADMIN
            return redirect()->to(route_to('admin.login'))
                            ->with('error', 'Akses ditolak! Area ini hanya untuk Admin.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu apa-apa setelah request
    }
}
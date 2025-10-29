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
        $currentPath = uri_string();

        // Bersihkan path untuk penyesuaian yang lebih baik
        $trimmedPath = rtrim($currentPath, '/');

        // 2. TENTUKAN PENGECUALIAN (Whitelisting)
        // Jika user mencoba mengakses halaman login atau register admin,
        // HENTIKAN filter dan izinkan akses ke halaman tersebut.
        // Jika tidak, Anda akan terjebak dalam redirect loop.
        if (in_array($trimmedPath, ['admin/login', 'admin/register'])) {
            return; // Hentikan filter. Izinkan Controller memuat View Login.
        }

        // 3. JALANKAN CEK OTORISASI (Jika bukan halaman login/register)
        // Cek jika user BELUM login ATAU role-nya BUKAN admin.
        // PENTING: Saya asumsikan Anda MENYIMPAN 'admin_role' di session.
        // Jika Anda hanya menyimpan 'role', silakan ganti 'admin_role' menjadi 'role'.
        if (!session()->get('isAdminLoggedIn') || session()->get('admin_role') !== 'admin') {
            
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

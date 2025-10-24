<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filter untuk membatasi akses ke halaman tertentu hanya untuk pengguna yang sudah login.
 */
class AuthFilter implements FilterInterface
{
    /**
     * Dijalankan sebelum Controller method dijalankan.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Pengecekan sesi: Jika pengguna belum login
        if (!session()->get('isLoggedIn')) {
            // Set pesan error
            session()->setFlashdata('error', 'Anda harus login untuk mengakses halaman tersebut.');

            // Arahkan kembali ke halaman login
            return redirect()->to(base_url('login'));
        }

        // Jika sudah login, lanjutkan ke Controller (return null)
        return null;
    }

    /**
     * Dijalankan setelah Controller method dijalankan.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada operasi yang dilakukan setelah controller
    }
}

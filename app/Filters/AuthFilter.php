<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Filter 'isLoggedIn'
     * Tujuannya: Memastikan user sudah login.
     * Jika belum, lempar ke halaman login yang sesuai.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Jika user BELUM login
        if (! session()->get('isLoggedIn')) {
            
            // Cek apakah ini rute 'admin'
            $segments = $request->getUri()->getSegments();
            if (!empty($segments) && $segments[0] === 'admin') {
                
                // Jika mencoba akses admin tapi belum login,
                // lempar ke login admin
                return redirect()->to(route_to('admin.login'))
                                 ->with('error', 'Silakan login sebagai Admin.');
            }

            // Jika BUKAN rute admin (rute student) dan belum login,
            // lempar ke login student (publik)
            return redirect()->to(base_url('login'))
                             ->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu apa-apa
    }
}
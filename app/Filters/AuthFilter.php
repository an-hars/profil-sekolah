<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Jika belum login
        if (!session()->get('isLoggedIn')) {
            
            // PERIKSA: Apakah ini rute admin?
            $segments = $request->getUri()->getSegments();
            
            if (!empty($segments) && $segments[0] === 'admin') {
                // Jika user mencoba mengakses rute 'admin/...'
                // JANGAN REDIRECT. Biarkan filter 'AdminFilter'
                // yang menangani ini.
                return;
            }

            // Jika BUKAN rute admin dan belum login,
            // baru lempar ke login user.
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu apa-apa
    }
}

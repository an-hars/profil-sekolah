<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    /**
     * Menampilkan halaman login admin.
     * Cek jika sudah login, lempar ke dashboard.
     */
    public function login()
    {
        // PERBAIKAN: Cek kunci session yang BENAR
        if (session()->get('isLoggedIn') && session()->get('role') === 'admin') {
            return redirect()->to(route_to('admin.dashboard'));
        }
        
        return view('admin/login'); // Pastikan Anda punya view ini
    }

    /**
     * Memproses percobaan login admin.
     */
    public function attemptLogin()
    {
        $session = session();
        $userModel = new UserModel();

        $loginIdentifier = $this->request->getPost('login'); // 'login' adalah nama input di form
        $password = $this->request->getPost('password');

        // Cari user berdasarkan email ATAU username
        $user = $userModel->findUserByEmailOrUsername($loginIdentifier);

        // Verifikasi user dan password
        if ($user && password_verify($password, $user['password'])) {
            
            // Cek jika akun aktif
            if ($user['is_active'] == 0) {
                $session->setFlashdata('error', 'Akun Anda belum aktif. Silakan hubungi administrator.');
                return redirect()->back()->withInput();
            }

            // Cek jika role-nya adalah admin
            if ($user['role'] !== 'admin') {
                $session->setFlashdata('error', 'Akun ini bukan akun admin.');
                return redirect()->back()->withInput();
            }

            // --- PERBAIKAN KUNCI SESSION ---
            // Sukses! Buat session dengan kunci yang BENAR
            $sessionData = [
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'email'      => $user['email'],
                'role'       => $user['role'], // Kunci yang BENAR (bukan 'admin_role')
                'isLoggedIn' => TRUE,         // Kunci yang BENAR (bukan 'isAdminLoggedIn')
            ];
            $session->set($sessionData);

            // Arahkan ke dashboard admin
            return redirect()->to(route_to('admin.dashboard'))
                             ->with('message', 'Login berhasil. Selamat datang!');

        } else {
            // Gagal login
            $session->setFlashdata('error', 'Username/Email atau Password salah.');
            return redirect()->back()->withInput();
        }
    }

    /**
     * Proses Logout Admin
     */
    public function logout()
    {
        // PERBAIKAN: Hapus session spesifik
        session()->remove(['user_id', 'username', 'email', 'role', 'isLoggedIn']);
        
        return redirect()->to(route_to('admin.login'))
                         ->with('message', 'Anda berhasil logout.');
    }
    
    /**
     * Menampilkan halaman registrasi admin
     */
    public function register()
    {
        helper(['form']);
        return view('admin/register'); // Pastikan Anda punya view ini
    }

    /**
     * Memproses percobaan registrasi admin
     */
    public function attemptRegister()
    {
        helper(['form']);
        $userModel = new UserModel();
        $session = session();

        $rules = [
            'username' => [
                'rules' => 'required|min_length[4]|max_length[100]|is_unique[users.username]',
                'errors' => [
                    'required' => 'Username wajib diisi.',
                    'is_unique' => 'Username ini sudah terdaftar.'
                ]
            ],
            'email' => [
                'rules' => 'required|max_length[255]|valid_email|is_unique[users.email]',
                'errors' => [
                    'required' => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique' => 'Email ini sudah terdaftar.'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[8]|max_length[255]',
                'errors' => [
                    'required' => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 8 karakter.'
                ]
            ],
            'password_confirm' => [
                'rules' => 'matches[password]',
                'errors' => [
                    'matches' => 'Konfirmasi password tidak sama dengan password.'
                ]
            ],
        ];

        if (! $this->validate($rules)) {
            // PERBAIKAN: Kirim 'errors' dengan benar saat redirect
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // --- PERBAIKAN HASHING GANDA ---
        // Biarkan UserModel (hook beforeInsert) yang melakukan hashing
        $data = [
            'username'    => $this->request->getPost('username'),
            'email'       => $this->request->getPost('email'),
            'password'    => $this->request->getPost('password'), // Kirim password mentah
            'role'        => 'admin', // Otomatis 'admin'
            'is_active'   => 1        // Otomatis aktif (asumsi)
        ];

        if ($userModel->save($data)) {
            $session->setFlashdata('message', 'Registrasi admin berhasil! Silakan login.');
            return redirect()->to(route_to('admin.login'));
        } else {
            $session->setFlashdata('error', 'Terjadi kesalahan saat menyimpan data.');
            return redirect()->back()->withInput();
        }
    }
}
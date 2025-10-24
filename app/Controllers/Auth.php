<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class Auth extends BaseController
{
    // Method untuk menampilkan halaman Login (GET: /login)
    public function login()
    {
        helper(['form']);
        
        // Cek jika pengguna sudah login, langsung arahkan ke Dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('dashboard'));
        }

        $data = [
            'title' => 'Halaman Login'
        ];
        
        return view('auth/login', $data); 
    }

    // Method untuk memproses form Login (POST: /authenticate)
    public function attemptLogin()
    {
        $userModel = new UserModel();

        // 1. Aturan Validasi Input
        $rules = [
            'username' => 'required', // Identifier (username/email)
            'password' => 'required',
        ];

        // Custom pesan kesalahan
        $messages = [
            'username' => [
                'required' => 'Kolom Username atau Email harus diisi.',
            ],
            'password' => [
                'required' => 'Kolom Password harus diisi.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            // Jika validasi gagal, kembalikan user ke form dengan error
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Ambil Kredensial dari Form
        $identifier = $this->request->getPost('username'); // Nilai dari input 'username'
        $password = $this->request->getPost('password');

        // 3. Cari Pengguna Berdasarkan Identifier
        $user = $userModel->findUserByIdentifier($identifier);

        // 4. Verifikasi Akun dan Password
        if (!$user) {
            // Pengguna tidak ditemukan
            session()->setFlashdata('error', 'Kredensial tidak valid. Akun tidak ditemukan.');
            return redirect()->back()->withInput();
        }

        // Verifikasi Password (HARUS menggunakan password_verify)
        if (!password_verify($password, $user['password'])) {
            // Password salah
            session()->setFlashdata('error', 'Kredensial tidak valid. Password salah.');
            return redirect()->back()->withInput();
        }
        
        // Cek status aktif (misal: 0 = belum aktif, 1 = aktif)
        // Jika Anda menggunakan verifikasi email, ini penting.
        if ($user['is_active'] == 0) {
            session()->setFlashdata('error', 'Akun Anda belum diaktifkan. Silakan periksa email Anda.');
            return redirect()->back()->withInput();
        }

        // 5. Login Berhasil: Set Session Pengguna
        $userSessionData = [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'isLoggedIn' => true,
        ];
        
        session()->set($userSessionData); 
        session()->setFlashdata('success', 'Anda berhasil login! Selamat datang kembali.');
        return redirect()->to(base_url('dashboard')); // Arahkan ke dashboard
    }


    // Method untuk menampilkan halaman Registrasi (GET: /register)
    public function register()
    {
        helper(['form']);
        
        // Cek jika pengguna sudah login, langsung arahkan ke Dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('dashboard'));
        }

        $data = [
            'title' => 'Buat Akun Baru'
        ];

        return view('auth/register', $data);
    }

    // Method untuk memproses form Registrasi (POST: /register)
    public function attemptRegister()
    {
        $userModel = new UserModel();

        // 1. Aturan Validasi untuk Registrasi
        $rules = [
            'username'=> 'required|alpha_numeric_space|min_length[3]|max_length[30]|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'pass_confirm' => 'required|matches[password]',
        ];
        
        // Custom pesan kesalahan registrasi
        $messages = [
            'username' => ['is_unique' => 'Username sudah terdaftar.'],
            'email' => ['is_unique' => 'Email sudah terdaftar.'],
            'pass_confirm' => ['matches' => 'Konfirmasi password tidak cocok dengan password.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // 2. Data Registrasi
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            // Password WAJIB di-hash sebelum disimpan ke database!
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT), 
            'is_active' => 1, // Set ke 1 untuk langsung aktif
        ];

        // 3. Simpan ke Database
        if ($userModel->insert($data)) {
            session()->setFlashdata('success', 'Akun berhasil dibuat! Silakan login.');
        } else {
             // Tangani error database jika insert gagal (meski validasi sudah lolos)
             session()->setFlashdata('error', 'Gagal menyimpan data. Silakan coba lagi.');
             return redirect()->back()->withInput();
        }

        return redirect()->to(base_url('login'));
    }

    // Method untuk Logout (GET: /logout)
    public function logout()
    {
        // Hapus semua data session terkait login
        session()->remove(['id', 'username', 'email', 'isLoggedIn']);

        return redirect()->to(base_url('login'))->with('success', 'Anda telah berhasil logout.');
    }
     public function index()
    {
        // Catatan: Pengecekan sesi manual di bawah ini sudah TIDAK DIPERLUKAN
        // jika Anda sudah mengaktifkan Filter 'auth' di $filters di atas.
        
        /* // Pengecekan sesi manual: Jika pengguna belum login, arahkan ke halaman login
        if (!session()->get('isLoggedIn')) {
            session()->setFlashdata('error', 'Anda harus login untuk mengakses Dashboard.');
            return redirect()->to(base_url('login'));
        }
        */

        $data = [
            'title' => 'Dashboard Pengguna',
            // Data sesi diambil langsung dari session yang sudah di-set oleh Auth::attemptLogin
            'username' => session()->get('username'),
            'email' => session()->get('email')
        ];

        // Memuat view dashboard/index.php
        return view('users/dashboard', $data);
    }
}

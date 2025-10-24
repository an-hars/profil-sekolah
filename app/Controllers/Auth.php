<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel; // Menggunakan UserModel dari remote
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    /**
     * @var UserModel
     */
    protected $userModel;

    public function __construct()
    {
        // Inisialisasi Model dan Helper (Diambil dari Versi Remote)
        $this->userModel = new UserModel();
        helper(['form', 'url']); 
    }

    // ==========================================================
    // LOGIN
    // ==========================================================

    /**
     * Menampilkan halaman Login (GET: /login)
     */
    public function login()
    {
        // Cegah user yang sudah login mengakses halaman login
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        $data = [
            'title' => 'Halaman Login'
        ];
        
        return view('auth/login', $data); 
    }

    /**
     * Memproses form Login (POST: /login)
     */
    public function attemptLogin()
    {
        $input = $this->request->getPost();
        
        // 1. Validasi Input (Menggabungkan kebutuhan email dan username/phone)
        $rules = [
            // User dapat login menggunakan Email, Username, atau Phone.
            'login_field' => 'required', 
            'password'    => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Asumsikan 'login_field' bisa berupa username atau email
        $loginField = $input['login_field'];
        $password = $input['password'];

        // 2. Cari user berdasarkan Username ATAU Email
        $user = $this->userModel->where('username', $loginField)
                                ->orWhere('email', $loginField)
                                ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Username/Email tidak ditemukan.');
        }

        // 3. Verifikasi Password
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Password salah. Coba lagi.');
        }

        // 4. Buat Sesi Login
        $sessionData = [
            'id'         => $user['id'],
            'username'   => $user['username'],
            'email'      => $user['email'],
            'role'       => $user['role'] ?? 'user', // Default 'user' jika role tidak ada
            'isLoggedIn' => true,
        ];
        session()->set($sessionData);

        // 5. Arahkan Berdasarkan Role
        if (($user['role'] ?? 'user') === 'admin') {
            return redirect()->to(base_url('/admin/dashboard'));
        } else {
            return redirect()->to(base_url('/')); 
        }
    }


    // ==========================================================
    // REGISTRASI
    // ==========================================================

    /**
     * Menampilkan halaman Registrasi (GET: /register)
     */
    public function register()
    {
        // Cegah user yang sudah login mengakses halaman registrasi
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        $data = [
            'title' => 'Buat Akun Baru'
        ];

        return view('auth/register', $data);
    }

    /**
     * Memproses form Registrasi (POST: /register)
     */
    public function attemptRegister()
    {
        // 1. Aturan Validasi untuk Registrasi (Menggunakan email dari versi lokal)
        $rules = [
            'username'     => 'required|alpha_numeric_space|min_length[3]|max_length[30]|is_unique[users.username]',
            'email'        => 'required|valid_email|is_unique[users.email]',
            'password'     => 'required|min_length[8]',
            'pass_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // 2. Data Registrasi
        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            // Password di-hash
            'password' => $this->request->getPost('password'), // UserModel harus menggunakan beforeInsert untuk hashing
            'role'     => 'user', // Set default role
        ];

        // 3. Simpan ke Database
        // Pastikan UserModel Anda memiliki properti $beforeInsert untuk hashing password!
        $this->userModel->save($data);
        
        session()->setFlashdata('success', 'Akun berhasil dibuat! Silakan login.');
        return redirect()->to(base_url('login'));
    }

    // ==========================================================
    // LOGOUT
    // ==========================================================
    
    /**
     * Logout User
     */
    public function logout()
    {
        // Menghapus semua data session dan menghancurkannya
        session()->destroy();
        return redirect()->to(base_url('login'))->with('success', 'Anda telah berhasil logout.');
    }
}

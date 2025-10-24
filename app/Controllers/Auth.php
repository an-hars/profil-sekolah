<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        // Helper form diperlukan untuk fungsi form_open() dan form_close() di View
        helper(['form', 'url']); 
    }

    // Tampilkan Form Registrasi
    public function register()
    {
        $data['pageTitle'] = 'Registrasi Akun Baru';
        // Tampilkan View registrasi
        return view('auth/register', $data); 
    }

    // Proses data Registrasi
    public function store()
    {
        // 1. Validasi Input
        $rules = [
            'username'     => 'required|alpha_numeric_space|min_length[3]|max_length[30]|is_unique[users.username]',
            'phone_number' => 'required|numeric|min_length[10]|max_length[15]|is_unique[users.phone_number]',
            'password'     => 'required|min_length[8]',
            'confirm_password' => 'matches[password]',
        ];

        if (! $this->validate($rules)) {
            // Jika validasi gagal, kembali ke form dengan error
            return view('auth/register', [
                'validation' => $this->validator,
                'pageTitle' => 'Registrasi Akun Baru'
            ]);
        }

        // 2. Simpan ke Database
        $data = [
            'username'     => $this->request->getPost('username'),
            'phone_number' => $this->request->getPost('phone_number'),
            'password'     => $this->request->getPost('password'), // Model akan meng-hash ini
            'role'         => 'user', // Default role adalah user
        ];

        $this->userModel->save($data);

        // 3. Beri pesan sukses dan arahkan ke Login
        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Tampilkan Form Login
    public function login()
    {
        $data['pageTitle'] = 'Login ke Akun Anda';
        // Tampilkan View login
        return view('auth/login', $data); 
    }

    // Proses data Login
    public function authenticate()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // 1. Cari user berdasarkan username
        $user = $this->userModel->where('username', $username)
                                ->orWhere('phone_number', $username) // Izinkan login dengan username atau nomor telepon
                                ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Username atau Nomor Telepon tidak ditemukan.');
        }

        // 2. Verifikasi Password
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Password salah. Coba lagi.');
        }

        // 3. Buat Sesi Login
        $session = session();
        $sessionData = [
            'id'       => $user['id'],
            'username' => $user['username'],
            'role'     => $user['role'],
            'isLoggedIn' => true,
        ];
        $session->set($sessionData);

        // 4. Arahkan Berdasarkan Role
        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/dashboard');
        } else {
            return redirect()->to('/'); // Arahkan user biasa ke homepage
        }
    }

    // Logout User
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }
}

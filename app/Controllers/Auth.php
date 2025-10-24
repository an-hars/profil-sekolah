<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel; // Import UserModel

class Auth extends BaseController
{
    // A. Method untuk menampilkan halaman Login (GET: /login)
    public function login()
    {
        helper(['form']);
        
        if (session()->get('isLoggedIn')) {
            // Jika sudah login, arahkan ke halaman utama
            return redirect()->to(base_url('/'));
        }

        $data = [
            'title' => 'Halaman Login'
        ];
        
        return view('auth/login', $data); 
    }

    // B. Method untuk memproses form Login (POST: /authenticate)
    public function attemptLogin()
    {
        $userModel = new UserModel();

        // 1. Aturan Validasi Input: Menggunakan 'username' (sesuai name input di view)
        $rules = [
            // Identifikasi dapat berupa username, email, atau nomor HP
            'username' => 'required', 
            'password' => 'required',
        ];

        // Custom pesan kesalahan
        $messages = [
            'username' => [
                'required' => 'Kolom Username/Email/Nomor Telepon harus diisi.',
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

        // 3. Cari Pengguna Berdasarkan Identifier (username/email/phone)
        $user = $userModel->findUserByIdentifier($identifier);

        // 4. Verifikasi
        if (!$user) {
            // Pengguna tidak ditemukan
            session()->setFlashdata('error', 'Kredensial tidak valid: Akun tidak ditemukan.');
            return redirect()->back()->withInput();
        }

        // Cek apakah password cocok (menggunakan password_verify karena kita menggunakan password_hash saat daftar)
        if (!password_verify($password, $user['password'])) {
            // Password salah
            session()->setFlashdata('error', 'Kredensial tidak valid: Password salah.');
            return redirect()->back()->withInput();
        }
        
        // Cek status aktif (opsional)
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
        return redirect()->to(base_url('/dashboard')); // Arahkan ke dashboard
    }


    // C. Method untuk menampilkan halaman Registrasi (GET: /register)
    public function register()
    {
        helper(['form']);
        
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        $data = [
            'title' => 'Buat Akun Baru'
        ];

        return view('auth/register', $data);
    }

    // D. Method untuk memproses form Registrasi (POST: /register)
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
            // Password HARUS di-hash sebelum disimpan ke database!
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT), 
            'is_active' => 1, // Atur ke 1 untuk langsung aktif (bisa diubah ke 0 untuk verifikasi email)
        ];

        // 3. Simpan ke Database
        try {
            $userModel->insert($data);
            session()->setFlashdata('success', 'Akun berhasil dibuat! Silakan login.');
        } catch (\Exception $e) {
             session()->setFlashdata('error', 'Gagal menyimpan data. Silakan coba lagi.');
             log_message('error', 'Gagal mendaftar: ' . $e->getMessage());
             return redirect()->back()->withInput();
        }

        return redirect()->to(base_url('login'));
    }

    // E. Method untuk Logout
    public function logout()
    {
        // Menghapus semua data session yang terkait dengan login
        session()->remove(['id', 'username', 'email', 'isLoggedIn']);
        // session()->destroy(); // Biasanya tidak disarankan menggunakan destroy() untuk menghindari kehilangan flashdata

        return redirect()->to(base_url('login'))->with('success', 'Anda telah berhasil logout.');
    }
}

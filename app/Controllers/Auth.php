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
            // Cek role untuk redirect yang benar
            $role = session()->get('role');
            if ($role === 'admin') {
                return redirect()->to(base_url('admin/dashboard'));
            } else {
                return redirect()->to(base_url('dashboard'));
            }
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
        $user = $userModel->findUserByEmailOrUsername($identifier); // Menggunakan nama fungsi yang benar

        // 4. Verifikasi Akun dan Password
        if (!$user) {
            // Pengguna tidak ditemukan
            session()->setFlashdata('error', 'Kredensial tidak valid. Akun tidak ditemukan.');
            return redirect()->back()->withInput();
        }

        // Verifikasi Password (HARUS menggunakan password_verify)
        // === PERBAIKAN DI SINI ===
        // Gunakan nama kolom password hash dari database Anda (kemungkinan 'password')
        if (!password_verify($password, $user['password'])) { // Ganti 'password_hash' menjadi 'password' atau nama kolom Anda
        // =========================
            // Password salah
            session()->setFlashdata('error', 'Kredensial tidak valid. Password salah.');
            return redirect()->back()->withInput();
        }

        // Cek status aktif (misal: 0 = belum aktif, 1 = aktif)
        // PERBAIKAN: Gunakan kolom 'active' dari UserModel baru Anda (jika ada)
        // Ganti 'is_active' dengan nama kolom status aktif Anda (misal 'active')
        if (isset($user['is_active']) && $user['is_active'] == 0) { // Sesuaikan nama kolom 'is_active'
            session()->setFlashdata('error', 'Akun Anda belum diaktifkan. Silakan hubungi admin.'); // Pesan disesuaikan
            return redirect()->back()->withInput();
        }

        // 5. Login Berhasil: Set Session Pengguna
        $userSessionData = [
            'user_id'         => $user['id'],
            'username'   => $user['username'],
            'email'      => $user['email'],
            'role'       => $user['role'], // Tambahkan role ke session
            'isLoggedIn' => true,
            // Tambahkan data lain yang mungkin Anda butuhkan
        ];

        session()->set($userSessionData);
        session()->setFlashdata('success', 'Anda berhasil login! Selamat datang kembali.');

        // Redirect berdasarkan role
        if ($user['role'] === 'admin') {
             return redirect()->to(base_url('admin/dashboard')); // Arahkan admin ke dashboard admin
        } else {
             return redirect()->to(base_url('dashboard')); // Arahkan user biasa ke dashboard biasa
        }
    }


    // Method untuk menampilkan halaman Registrasi (GET: /register)
    public function register()
    {
        helper(['form']);

        // Cek jika pengguna sudah login, langsung arahkan ke Dashboard
        if (session()->get('isLoggedIn')) {
             // Cek role untuk redirect yang benar
            $role = session()->get('role');
            if ($role === 'admin') {
                return redirect()->to(base_url('admin/dashboard'));
            } else {
                return redirect()->to(base_url('dashboard'));
            }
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
        // Biarkan Model yang melakukan hash password via callback
        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'), // Kirim password mentah
            'role'     => 'user', // Default role untuk registrasi user biasa
            'is_active'=> 1, // Set ke 1 untuk langsung aktif (Ganti 'is_active' jika nama kolom beda)
        ];

        // 3. Simpan ke Database via Model (gunakan save() agar callback hash terpanggil)
        if ($userModel->save($data)) {
            session()->setFlashdata('success', 'Akun berhasil dibuat! Silakan login.');
        } else {
             // Tangani error database jika insert gagal
             session()->setFlashdata('error', 'Gagal menyimpan data. Silakan coba lagi.');
             // Tambahkan logging error jika perlu: log_message('error', print_r($userModel->errors(), true));
             return redirect()->back()->withInput();
        }

        return redirect()->to(base_url('login'));
    }

    // Method untuk Logout (GET: /logout)
    public function logout()
    {
        // Hapus semua data session terkait login
        session()->remove(['id', 'username', 'email', 'role', 'isLoggedIn']); // Hapus role juga

        // Opsi: Hancurkan seluruh session (jika tidak ada data lain yg perlu disimpan)
        // session()->destroy();

        return redirect()->to(base_url('login'))->with('success', 'Anda telah berhasil logout.');
    }
}


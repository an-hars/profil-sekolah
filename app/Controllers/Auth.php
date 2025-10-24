<<<<<<< HEAD
<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    // A. Method untuk menampilkan halaman Login (GET: /login)
    public function login()
    {
        // PERBAIKAN: Menggunakan Session standar CI4 karena auth()->loggedIn() membutuhkan CodeIgniter Shield.
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        $data = [
            'title' => 'Halaman Login'
        ];
        
        // Memuat view login. Pastikan file ada di 'app/Views/auth/login.php'
        return view('auth/login', $data); 
    }

    // B. Method untuk memproses form Login (POST: /login)
    public function attemptLogin()
    {
        // 1. Validasi Input (Anda perlu menambahkan aturan validasi yang lebih ketat)
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            // Jika validasi gagal, kembalikan user ke form dengan error
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Proses Otentikasi (gunakan service otentikasi CodeIgniter 4/Shield jika ada)
        // Di sini Anda akan berinteraksi dengan model User Anda untuk mencocokkan kredensial.
        
        // *CATATAN PENTING:* Karena ini contoh dasar, kita hanya simulasikan success.
        
        // Contoh Logika Otentikasi Sederhana:
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Ganti bagian ini dengan logika MENGAMBIL DATA USER DARI DATABASE!
        // Contoh: $user = $userModel->where('email', $email)->first();
        
        // --- SIMULASI LOGIN BERHASIL ---
        // Jika login berhasil, set session:
        session()->set('isLoggedIn', true); 
        session()->setFlashdata('success', 'Anda berhasil login! (Ini hanya simulasi)');
        return redirect()->to(base_url('/dashboard')); // Arahkan ke dashboard

        
        // Jika login gagal:
        // session()->setFlashdata('error', 'Email atau Password salah.');
        // return redirect()->back()->withInput();
    }


    // C. Method untuk menampilkan halaman Registrasi (GET: /register)
    public function register()
    {
        // PERBAIKAN: Menggunakan Session standar CI4.
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        $data = [
            'title' => 'Buat Akun Baru'
        ];

        // Memuat view register. Pastikan file ada di 'app/Views/auth/register.php'
        return view('auth/register', $data);
    }

    // D. Method untuk memproses form Registrasi (POST: /register)
    public function attemptRegister()
    {
        // 1. Aturan Validasi untuk Registrasi
        $rules = [
            'username' => 'required|alpha_numeric_space|min_length[3]|max_length[30]|is_unique[users.username]',
            'email'  => 'required|valid_email|is_unique[users.email]',
            'password'=> 'required|min_length[8]',
            'pass_confirm'=> 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // 2. Data Registrasi
        $data = [
            'username' => $this->request->getPost('username'),
            'email'=> $this->request->getPost('email'),
            // Password HARUS di-hash sebelum disimpan ke database!
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT), 
        ];

        // 3. Simpan ke Database
        // Di sini Anda akan menggunakan User Model Anda untuk menyimpan data.
        // Contoh: $userModel = new \App\Models\UserModel();
        // Contoh: $userModel->insert($data);
        
        session()->setFlashdata('success', 'Akun berhasil dibuat! Silakan login.');
        return redirect()->to(base_url('login'));
    }

    // E. Method untuk Logout
    public function logout()
    {
        // Menghapus session 'isLoggedIn' dan semua data session
        session()->remove('isLoggedIn');
        session()->destroy(); 

        return redirect()->to(base_url('login'))->with('success', 'Anda telah berhasil logout.');
=======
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
>>>>>>> 0e3a2868d6fb850a30dcbb413947ddf561e964c2
    }
}

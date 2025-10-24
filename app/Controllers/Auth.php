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
    }
}

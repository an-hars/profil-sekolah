<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    // ... (fungsi login() biarkan sama) ...
    public function login()
    {
        if (session()->get('isAdminLoggedIn')) {
            return redirect()->to(route_to('admin.dashboard'));
        }
        return view('admin/login');
    }


    /**
     * Memproses percobaan login (TELAH DISESUAIKAN)
     */
    public function attemptLogin()
    {
        $session = session();
        $userModel = new UserModel();

        $loginIdentifier = $this->request->getPost('login');
        $password = $this->request->getPost('password');

        $user = $userModel->findUserByEmailOrUsername($loginIdentifier);

        // Cek User, Password, dan Role
        // 1. Cek apakah user ditemukan
        // 2. Verifikasi password (menggunakan kolom 'password' kamu)
        if ($user && password_verify($password, $user['password'])) {
            
            // 3. Cek apakah akun aktif
            if ($user['is_active'] == 0) {
                $session->setFlashdata('error', 'Akun Anda belum aktif. Silakan hubungi administrator.');
                return redirect()->back()->withInput();
            }

            // 4. Cek apakah dia admin
            if ($user['role'] !== 'admin') {
                $session->setFlashdata('error', 'Akun ini bukan akun admin.');
                return redirect()->back()->withInput();
            }

            // Sukses! Buat session untuk admin
            $adminSessionData = [
                'admin_id'       => $user['id'],
                'admin_username' => $user['username'],
                'admin_email'    => $user['email'],
                'isAdminLoggedIn' => TRUE
            ];
            $session->set($adminSessionData);

            return redirect()->to(route_to('admin.dashboard'));

        } else {
            // Gagal login
            $session->setFlashdata('error', 'Username/Email atau Password salah.');
            return redirect()->back()->withInput();
        }
    }

    // ... (fungsi logout() biarkan sama) ...
    public function logout()
    {
        session()->destroy();
        return redirect()->to(route_to('admin.login'))
                         ->with('success', 'Anda berhasil logout.');
    }
    public function register()
    {
        // Membantu view memuat fungsi form_open()
        helper(['form']);
        
        // Kita akan menggunakan layout 'university_layout' seperti yang kamu minta
        // Jadi kita tidak perlu mengirimkan data $errors secara manual
        // Cukup tampilkan view-nya
        return view('admin/register');
    }

    /**
     * Memproses percobaan registrasi admin
     */
    public function attemptRegister()
    {
        helper(['form']);
        $userModel = new UserModel();
        $session = session();

        // 1. Tentukan Aturan Validasi
        // (Sesuai dengan tabel 'users' kamu)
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

        // 2. Jalankan Validasi
        if (! $this->validate($rules)) {
            // Jika validasi gagal, kembali ke halaman register dengan error
            // Kita akan kirim data $errors ke view
            return view('admin/register', [
                'errors' => $this->validator->getErrors()
            ]);
        }

        // 3. Jika Validasi Lolos, Simpan Data
        $data = [
            'username'    => $this->request->getPost('username'),
            'email'       => $this->request->getPost('email'),
            // HASH PASSWORD! Jangan simpan teks biasa.
            'password'    => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'        => 'admin', // LANGSUNG SET SEBAGAI ADMIN
            'is_active'   => 1        // LANGSUNG AKTIFKAN
        ];

        // Simpan ke database menggunakan model
        if ($userModel->save($data)) {
            // Sukses
            $session->setFlashdata('success', 'Registrasi admin berhasil! Silakan login.');
            return redirect()->to(route_to('admin.login'));
        } else {
            // Gagal menyimpan (jarang terjadi jika validasi lolos)
            $session->setFlashdata('error', 'Terjadi kesalahan saat menyimpan data.');
            return redirect()->back()->withInput();
        }
    }
}

<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isAdminLoggedIn')) {
            return redirect()->to(route_to('admin.dashboard'));
        }
        return view('admin/login');
    }

    public function attemptLogin()
    {
        $session = session();
        $userModel = new UserModel();

        $loginIdentifier = $this->request->getPost('login');
        $password = $this->request->getPost('password');

        $user = $userModel->findUserByEmailOrUsername($loginIdentifier);

        if ($user && password_verify($password, $user['password'])) {
            
            if ($user['is_active'] == 0) {
                $session->setFlashdata('error', 'Akun Anda belum aktif. Silakan hubungi administrator.');
                return redirect()->back()->withInput();
            }

            if ($user['role'] !== 'admin') {
                $session->setFlashdata('error', 'Akun ini bukan akun admin.');
                return redirect()->back()->withInput();
            }

            // Sukses! Buat session untuk admin
            $adminSessionData = [
                'admin_id'      => $user['id'],
                'admin_username' => $user['username'],
                'admin_email'    => $user['email'],
                'admin_role'     => $user['role'], // Kunci session yang dibutuhkan filter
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

    public function logout()
    {
        session()->destroy();
        return redirect()->to(route_to('admin.login'))
                         ->with('success', 'Anda berhasil logout.');
    }
    
    public function register()
    {
        helper(['form']);
        return view('admin/register');
    }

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
            return view('admin/register', [
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'username'      => $this->request->getPost('username'),
            'email'         => $this->request->getPost('email'),
            'password'      => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'admin', 
            'is_active'     => 1       
        ];

        if ($userModel->save($data)) {
            $session->setFlashdata('success', 'Registrasi admin berhasil! Silakan login.');
            return redirect()->to(route_to('admin.login'));
        } else {
            $session->setFlashdata('error', 'Terjadi kesalahan saat menyimpan data.');
            return redirect()->back()->withInput();
        }
    }
}

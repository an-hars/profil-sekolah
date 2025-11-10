<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel; // Pastikan memuat UserModel Anda

class UserController extends BaseController
{
    /**
     * Variabel untuk menyimpan instance dari UserModel.
     * @var UserModel
     */
    protected $userModel;

    public function __construct()
    {
        // Muat UserModel saat controller diinisialisasi
        $this->userModel = new UserModel(); 
        
        // Muat helper 'form' agar bisa dipakai di view
        helper(['form']);
    }

    /**
     * Menampilkan daftar semua user.
     * Halaman ini diakses melalui: GET /admin/users
     */
    public function index()
    {
        $data = [
            'title' => 'Kelola User',
            'users' => $this->userModel->findAll() // Ambil semua data user
        ];

        // Tampilkan view 'index' dan kirim data 'title' dan 'users'
        return view('admin/users/index', $data);
    }

    /**
     * Menampilkan form untuk membuat user baru.
     * Halaman ini diakses melalui: GET /admin/users/new
     */
    public function new()
    {
        $data = [
            'title' => 'Tambah User Baru',
            // Kirim service 'validation' ke view agar bisa menampilkan error
            'validation' => $this->validator 
        ];
        
        return view('admin/users/new', $data);
    }

    /**
     * Memproses penyimpanan data user baru ke database.
     * Aksi ini dipicu oleh: POST /admin/users
     */
    public function create()
    {
        // Tentukan aturan validasi untuk data yang dikirim dari form
        $rules = [
            'username'     => 'required|min_length[5]|is_unique[users.username]',
            'email'        => 'required|valid_email|is_unique[users.email]',
            'role'         => 'required|in_list[admin,student]',
            'is_active'    => 'required|in_list[0,1]',
            'password'     => 'required|min_length[8]',
            'pass_confirm' => 'required|matches[password]' // Pastikan password konfirmasi sama
        ];

        // Jalankan validasi
        if (! $this->validate($rules)) {
            // Jika validasi gagal, kembalikan user ke form 'new'
            // 'withInput()' akan membawa kembali data yang sudah diisi
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // --- PERBAIKAN (Baris 79) ---
        // Menggunakan getPost() dengan filter array_keys() agar linter tidak error
        $data = $this->request->getPost(array_keys($rules));

        // Hapus 'pass_confirm' dari data, karena tidak perlu disimpan di database
        // (getPost() di atas juga mengambil 'pass_confirm', jadi kita hapus di sini)
        unset($data['pass_confirm']);
        
        // Simpan data ke database menggunakan model
        // Model Anda akan otomatis melakukan hash password (karena ada 'beforeInsert')
        if ($this->userModel->save($data)) {
            // Jika sukses, arahkan kembali ke halaman daftar user
            return redirect()->to(route_to('admin.users.index'))
                             ->with('message', 'User baru berhasil ditambahkan.');
        } else {
            // Jika gagal, kembalikan ke form
            return redirect()->back()->withInput()
                             ->with('error', 'Terjadi kesalahan saat menyimpan data.');
        }
    }

    /**
     * Menampilkan detail satu user.
     * Halaman ini diakses melalui: GET /admin/users/[id]
     * (Dalam kasus ini, kita langsung arahkan ke 'edit')
     */
    public function show($id = null)
    {
        // Mengarahkan ke halaman 'edit' karena biasanya lebih fungsional
        return redirect()->to(route_to('admin.users.edit', $id));
    }

    /**
     * Menampilkan form untuk mengedit user yang ada.
     * Halaman ini diakses melalui: GET /admin/users/[id]/edit
     */
    public function edit($id = null)
    {
        // Cari user di database berdasarkan ID
        $user = $this->userModel->find($id); // Model Anda mengembalikan array

        // Jika user dengan ID tsb tidak ditemukan, tampilkan error 404
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('User tidak ditemukan.');
        }

        // Siapkan data untuk dikirim ke view
        $data = [
            'title' => 'Edit User: ' . esc($user['username']),
            'user'  => $user, // Kirim data user yang akan diedit
            'validation' => $this->validator
        ];
        
        return view('admin/users/edit', $data);
    }

    /**
     * Memproses update data user ke database.
     * Aksi ini dipicu oleh: PUT/PATCH /admin/users/[id]
     */
    public function update($id = null)
    {
        // Cek apakah user ada
        $user = $this->userModel->find($id);
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('User tidak ditemukan.');
        }

        // Aturan validasi untuk update
        // 'is_unique' perlu menyertakan ID user saat ini agar tidak error
        $rules = [
            'username'  => "required|min_length[5]|is_unique[users.username,id,{$id}]",
            'email'     => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role'      => 'required|in_list[admin,student]',
            'is_active' => 'required|in_list[0,1]',
        ];
        
        // Validasi password HANYA JIKA diisi (opsional)
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[8]';
            $rules['pass_confirm'] = 'matches[password]';
        }

        // Jalankan validasi
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // --- PERBAIKAN (Baris 165) ---
        // Menggunakan getPost() dengan filter array_keys() agar linter tidak error
        $data = $this->request->getPost(array_keys($rules));

        // Jika password di form dikosongkan, jangan update password di database
        if (empty($data['password'])) {
            unset($data['password']);
        }
        
        // Hapus 'pass_confirm'
        unset($data['pass_confirm']);

        // Update data di database
        if ($this->userModel->update($id, $data)) {
            return redirect()->to(route_to('admin.users.index'))
                             ->with('message', 'Data user berhasil diperbarui.');
        } else {
            return redirect()->back()->withInput()
                             ->with('error', 'Terjadi kesalahan saat memperbarui data.');
        }
    }

    /**
     * Menghapus user dari database.
     * Aksi ini dipicu oleh: DELETE /admin/users/[id]
     */
    public function delete($id = null)
    {
        // Cek apakah user ada
        $user = $this->userModel->find($id);
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('User tidak ditemukan.');
        }

        // Lakukan penghapusan
        if ($this->userModel->delete($id)) {
            return redirect()->to(route_to('admin.users.index'))
                             ->with('message', 'User berhasil dihapus.');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus user.');
        }
    }
}
<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TeacherModel; // Pastikan Model di-import

class TeacherController extends BaseController
{
    /**
     * Menampilkan daftar semua guru (teachers).
     */
    public function index()
    {
        // Inisialisasi Model
        $teacherModel = new TeacherModel();
        
        $data = [
            // Memanggil query builder dari instance Model
            'teachers' => $teacherModel->orderBy('name', 'ASC')->findAll(),
            'title' => 'Kelola Teachers' // Judul halaman
        ];

        return view('admin/teachers/index', $data);
    }

    /**
     * Menampilkan form untuk menambah guru baru.
     */
    public function new()
    {
        $data = [
            'teacher' => null, // Data guru kosong saat menambah baru
            'title' => 'Tambah Guru Baru'
        ];
        return view('admin/teachers/form', $data);
    }

    /**
     * Menyimpan data guru baru ke database.
     */
    public function create()
    {
        $teacherModel = new TeacherModel();
        
        // 1. Aturan Validasi (Termasuk untuk upload gambar)
        $rules = [
            'name'      => 'required|min_length[3]',
            'position'  => 'required',
            'bio'       => 'permit_empty',
            // Pastikan Anda memvalidasi jenis file gambar yang diizinkan
            'image_file' => 'uploaded[image_file]|max_size[image_file,2048]|is_image[image_file,mime_in[image/jpg,image/jpeg,image/png,image/webp]]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Mengelola File Gambar
        $img = $this->request->getFile('image_file');
        
        // Pastikan folder 'public/uploads/teachers' ADA
        $uploadPath = FCPATH . 'uploads/teachers/';
        if (!is_dir($uploadPath)) {
             // Coba buat folder jika belum ada
            if (!mkdir($uploadPath, 0777, true)) {
                 // Jika gagal buat folder, beri pesan error
                return redirect()->back()->withInput()->with('error', 'Gagal membuat direktori upload. Pastikan folder public/uploads/teachers dapat ditulisi.');
            }
        }
        
        $newName = $img->getRandomName();
        $img->move($uploadPath, $newName);
        
        // 3. Menyiapkan Data untuk Disimpan
        $data = [
            'name'      => $this->request->getPost('name'),
            'position'  => $this->request->getPost('position'),
            'bio'       => $this->request->getPost('bio'),
            'image_url' => 'uploads/teachers/' . $newName // Simpan path relatif ke DB
        ];

        // 4. Simpan ke Database (Model secara otomatis menangani $allowedFields)
        $teacherModel->save($data);

        // 5. Redirect ke halaman edit (untuk alur kerja yang lebih baik)
        $newTeacherId = $teacherModel->getInsertID();
        return redirect()->to(route_to('admin.teachers.edit', $newTeacherId))
                         ->with('message', 'Data guru berhasil ditambahkan. Anda sekarang bisa memeriksanya.');
    }

    /**
     * Menampilkan form untuk mengedit guru yang ada.
     */
    public function edit($id = null)
    {
        $teacherModel = new TeacherModel();
        $teacher = $teacherModel->find($id);

        if (!$teacher) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Guru tidak ditemukan');
        }

        $data = [
            'teacher' => $teacher,
            'title' => 'Edit Guru: ' . $teacher['name']
        ];
        return view('admin/teachers/form', $data);
    }

    /**
     * Memperbarui data guru di database.
     */
    public function update($id = null)
    {
        $teacherModel = new TeacherModel();
        $oldTeacher = $teacherModel->find($id);

        if (!$oldTeacher) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Guru tidak ditemukan');
        }

        // 1. Aturan Validasi
        $rules = [
            'name'     => 'required|min_length[3]',
            'position' => 'required',
            'bio'      => 'permit_empty'
        ];

        // Validasi gambar HANYA jika file baru di-upload
        $img = $this->request->getFile('image_file');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $rules['image_file'] = 'max_size[image_file,2048]|is_image[image_file,mime_in[image/jpg,image/jpeg,image/png,image/webp]]';
        }

        if (!$this->validate($rules)) {
            // Jika validasi gagal
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Menyiapkan Data untuk Update
        $data = [
            'name'     => $this->request->getPost('name'),
            'position' => $this->request->getPost('position'),
            'bio'      => $this->request->getPost('bio'),
        ];

        // 3. Mengelola Upload Gambar (jika ada)
        if ($img && $img->isValid() && !$img->hasMoved()) {
            // Hapus gambar lama
            $oldImagePath = FCPATH . $oldTeacher['image_url'];
            if (file_exists($oldImagePath) && is_file($oldImagePath)) {
                @unlink($oldImagePath); // Gunakan @ untuk menekan error jika gagal hapus
            }
            
            // Simpan gambar baru
            $uploadPath = FCPATH . 'uploads/teachers/';
            $newName = $img->getRandomName();
            $img->move($uploadPath, $newName);
            
            $data['image_url'] = 'uploads/teachers/' . $newName; // Update path gambar
        }

        // 4. Update Database
        $teacherModel->update($id, $data);

        // 5. Redirect kembali ke form edit dengan pesan sukses
        return redirect()->back()->withInput()
                         ->with('message', 'Data guru berhasil diperbarui.');
    }

    /**
     * Menghapus guru dari database.
     */
    public function delete($id = null)
    {
        $teacherModel = new TeacherModel();
        $teacher = $teacherModel->find($id);

        if ($teacher) {
            // Hapus gambar terkait
            $imagePath = FCPATH . $teacher['image_url'];
            if (file_exists($imagePath) && is_file($imagePath)) {
                @unlink($imagePath);
            }

            // Hapus data dari database
            $teacherModel->delete($id);

            return redirect()->to(route_to('admin.teachers.index'))
                             ->with('message', 'Data guru berhasil dihapus.');
        }

        return redirect()->to(route_to('admin.teachers.index'))
                         ->with('error', 'Guru tidak ditemukan.');
    }
}

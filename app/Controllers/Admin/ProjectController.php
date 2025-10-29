<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProjectModel; // Pastikan Model ini ada di app/Models/

class ProjectController extends BaseController
{
    protected $projectModel;
    protected $uploadPath = 'uploads/projects/'; // Path relatif di dalam 'public/'

    public function __construct()
    {
        $this->projectModel = new ProjectModel();
        // Pastikan folder upload ada, jika tidak coba buat
        $fullUploadPath = FCPATH . $this->uploadPath;
        if (!is_dir($fullUploadPath)) {
            // @ suppress error jika folder sudah ada (race condition)
            @mkdir($fullUploadPath, 0777, true); 
        }
    }

    /**
     * Menampilkan galeri proyek di halaman admin.
     */
    public function index()
    {
        $data = [
            // Ambil data terbaru di paling atas
            'projects' => $this->projectModel->orderBy('created_at', 'DESC')->findAll(), 
            'title'    => 'Kelola Projects',
        ];
        // Memuat view galeri admin
        return view('admin/projects/index', $data); 
    }

    /**
     * Menampilkan form kosong untuk menambah proyek baru.
     */
    public function new()
    {
        $data = [
            'project' => null, // Tandai sebagai form 'create'
            'title'   => 'Tambah Proyek Baru',
        ];
         // Memuat view form
        return view('admin/projects/form', $data);
    }

    /**
     * Menyimpan data proyek baru yang dikirim dari form.
     */
    public function create()
    {
        // Aturan validasi input
        $rules = [
            // Judul & Alt Text opsional
            'title'      => 'permit_empty|max_length[255]', 
            'alt_text'   => 'permit_empty|max_length[255]',
             // Gambar wajib diisi saat membuat baru
            'image_file' => 'uploaded[image_file]|max_size[image_file,2048]|is_image[image_file,mime_in[image_file,image/jpg,image/jpeg,image/png,image/webp]]',
        ];

        if (!$this->validate($rules)) {
            // Jika validasi gagal, kembali ke form dengan error
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $img = $this->request->getFile('image_file');
        
        // Double check validitas file
        if (!$img->isValid()) {
             return redirect()->back()->withInput()->with('errors', ['Gambar tidak valid: ' . $img->getErrorString() . '(' . $img->getError() . ')']);
        }

        $newName = $img->getRandomName(); // Buat nama file acak

        // Pindahkan file ke folder upload
        if (!$img->move(FCPATH . $this->uploadPath, $newName)) {
             // Jika gagal pindah, beri error
             return redirect()->back()->withInput()->with('errors', ['Gagal mengupload gambar. Pastikan folder ' . $this->uploadPath . ' dapat ditulisi (writable).']);
        }

        // Siapkan data untuk disimpan ke database
        $data = [
            'title'     => $this->request->getPost('title'),
            // Jika alt_text kosong, gunakan title sebagai fallback
            'alt_text'  => $this->request->getPost('alt_text') ?: $this->request->getPost('title'), 
             // Simpan path relatif ke database (contoh: uploads/projects/namafile.jpg)
            'image_url' => $this->uploadPath . $newName, 
        ];

        // Simpan data menggunakan Model
        if ($this->projectModel->save($data)) {
            // Jika berhasil, redirect ke halaman edit item baru dengan pesan sukses
            $newId = $this->projectModel->getInsertID();
             return redirect()->to(base_url('admin/projects/edit/' . $newId)) 
                             ->with('message', 'Proyek baru berhasil ditambahkan.');
        } else {
             // Jika model gagal menyimpan (misal karena error DB), kembali dengan error model
             return redirect()->back()->withInput()->with('errors', $this->projectModel->errors());
        }
    }

    /**
     * Menampilkan form edit berisi data proyek yang sudah ada.
     */
    public function edit($id = null)
    {
        // Cari proyek berdasarkan ID
        $project = $this->projectModel->find($id);
        // Jika tidak ditemukan, tampilkan error 404
        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Proyek dengan ID ' . $id . ' tidak ditemukan');
        }

        $data = [
            'project' => $project, // Kirim data proyek ke view
            'title'   => 'Edit Proyek',
        ];
        // Memuat view form (view yang sama dengan 'new')
        return view('admin/projects/form', $data);
    }

    /**
     * Memperbarui data proyek yang ada di database.
     */
    public function update($id = null)
    {
        // Cari data lama untuk referensi (misal: hapus gambar lama)
        $oldProject = $this->projectModel->find($id);
        if (!$oldProject) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Proyek dengan ID ' . $id . ' tidak ditemukan');
        }

        // Aturan validasi (gambar tidak wajib 'uploaded' saat update)
        $rules = [
            'title'    => 'permit_empty|max_length[255]',
            'alt_text' => 'permit_empty|max_length[255]',
        ];

        $img = $this->request->getFile('image_file');
        // Hanya tambahkan validasi gambar JIKA ada file baru yang diupload
        if ($img && $img->isValid()) {
            $rules['image_file'] = 'max_size[image_file,2048]|is_image[image_file,mime_in[image_file,image/jpg,image/jpeg,image/png,image/webp]]';
        }

        if (!$this->validate($rules)) {
            // Jika validasi gagal
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Siapkan data dasar untuk diupdate
        $data = [
            'title'    => $this->request->getPost('title'),
            'alt_text' => $this->request->getPost('alt_text') ?: $this->request->getPost('title'), 
        ];

        // Cek apakah ada gambar BARU yang valid dan belum dipindah
        if ($img && $img->isValid() && !$img->hasMoved()) {
            // 1. Hapus gambar LAMA jika ada
            $oldImagePath = FCPATH . $oldProject['image_url'];
            // Pastikan path tidak kosong & file benar-benar ada sebelum menghapus
            if (!empty($oldProject['image_url']) && file_exists($oldImagePath) && is_file($oldImagePath)) {
                @unlink($oldImagePath); // Gunakan @ untuk menekan error jika file tidak bisa dihapus
            }

            // 2. Simpan gambar BARU
            $newName = $img->getRandomName();
            if (!$img->move(FCPATH . $this->uploadPath, $newName)) {
                 return redirect()->back()->withInput()->with('errors', ['Gagal mengupload gambar baru.']);
            }
             // 3. Update path gambar di data yang akan disimpan
            $data['image_url'] = $this->uploadPath . $newName; 
        } else {
            // Jika tidak ada gambar baru, JANGAN ubah path gambar di database
            // Biarkan path lama tetap tersimpan
            // Kita bisa mengambil path lama dari input hidden jika diperlukan, tapi sebaiknya tidak diubah jika tidak ada file baru.
             $data['image_url'] = $oldProject['image_url']; // Pertahankan path lama
        }

        // Update data di database menggunakan Model
        if ($this->projectModel->update($id, $data)) {
             // Jika berhasil, kembali ke halaman edit dengan pesan sukses
            return redirect()->back() // Tetap di halaman edit
                             ->with('message', 'Proyek berhasil diperbarui.');
        } else {
            // Jika gagal update
             return redirect()->back()->withInput()->with('errors', $this->projectModel->errors());
        }
    }

    /**
     * Menghapus data proyek (dan file gambarnya).
     */
    public function delete($id = null)
    {
        // Cari data proyek yang akan dihapus
        $project = $this->projectModel->find($id);
        if ($project) {
            // 1. Hapus file gambar terkait jika ada
            $imagePath = FCPATH . $project['image_url'];
             if (!empty($project['image_url']) && file_exists($imagePath) && is_file($imagePath)) {
                @unlink($imagePath);
            }

            // 2. Hapus data dari database
            if ($this->projectModel->delete($id)) {
                 // Jika berhasil hapus, kembali ke daftar dengan pesan sukses
                 return redirect()->to(base_url('admin/projects')) 
                                 ->with('message', 'Proyek berhasil dihapus.');
            } else {
                // Jika gagal hapus dari DB
                 return redirect()->to(base_url('admin/projects'))
                                 ->with('error', 'Gagal menghapus proyek dari database.');
            }

        } else {
             // Jika data tidak ditemukan
             return redirect()->to(base_url('admin/projects'))
                         ->with('error', 'Proyek tidak ditemukan.');
        }
    }
}


<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventModel;

class EventController extends BaseController
{
    protected $eventModel;
    protected $uploadPath; // Definisikan path upload di sini

    public function __construct()
    {
        $this->eventModel = new EventModel();
        
        // FCPATH mengarah ke folder 'public/'
        // Pastikan 'public/uploads/events/' ada dan writable
        // Ini adalah PERBAIKAN PENTING dari WRITEPATH
        $this->uploadPath = FCPATH . 'uploads/events/'; 
    }

    /**
     * Menampilkan daftar semua event.
     */
    public function index()
    {
        $data = [
            'events' => $this->eventModel->orderBy('event_date', 'DESC')->findAll(),
        ];
        
        // === PERUBAHAN DI SINI ===
        // Mengubah view yang dimuat dari 'index' menjadi 'daftar_events'
        return view('admin/events/daftar_event', $data);
        // =========================
    }

    /**
     * Menampilkan form untuk membuat event baru.
     */
    public function new()
    {
        $data = [
            'event' => null, // Data event kosong untuk form 'create'
        ];
        return view('admin/events/form', $data);
    }

    /**
     * Memproses penyimpanan event baru.
     */
    public function create()
    {
        // Validasi sekarang mencari 'image_file'
        $validationRules = [
            'title' => 'required|min_length[5]|max_length[255]',
            'event_date' => 'required|valid_date',
            'image_file' => 'uploaded[image_file]|max_size[image_file,2048]|is_image[image_file]|mime_in[image_file,image/png,image/jpeg,image/webp]',
            'description' => 'permit_empty|max_length[5000]'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $img = $this->request->getFile('image_file');

        if ($img->isValid() && !$img->hasMoved()) {
            $newName = $img->getRandomName();
            
            // Pindahkan file ke 'public/uploads/events/' (menggunakan $this->uploadPath)
            $img->move($this->uploadPath, $newName);
            
            // Simpan path relatif (TANPA FCPATH) ke database
            // Ini akan menjadi 'uploads/events/namagambar.jpg'
            $dbPath = 'uploads/events/' . $newName;

            $data = [
                'title' => $this->request->getPost('title'),
                'event_date' => $this->request->getPost('event_date'),
                'description' => $this->request->getPost('description'),
                'image_url' => $dbPath, // Simpan path baru
            ];

            if ($this->eventModel->save($data)) {
                
                // === PERUBAHAN DI SINI (CREATE) ===
                // Ambil ID dari item yang BARU SAJA disimpan
                $newId = $this->eventModel->getInsertID();
                
                // Arahkan ke halaman EDIT untuk item baru tersebut, dengan pesan sukses
                return redirect()->to(route_to('admin.events.edit', $newId))
                                 ->with('message', 'Event baru berhasil ditambahkan.');
                // ===================================

            } else {
                return redirect()->back()->withInput()->with('errors', ['Gagal menyimpan data ke database.']);
            }
        }

        return redirect()->back()->withInput()->with('errors', ['Gagal mengupload gambar.']);
    }

    /**
     * Menampilkan form untuk mengedit event.
     */
    public function edit($id = null)
    {
        $event = $this->eventModel->find($id);
        if (!$event) {
            // Tampilkan error 404 jika data tidak ditemukan
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'event' => $event,
        ];
        return view('admin/events/form', $data);
    }

    /**
     * Memproses pembaruan event.
     */
    public function update($id = null)
    {
        // Validasi 'image_file' tidak 'uploaded' (karena opsional saat update)
        $validationRules = [
            'title' => 'required|min_length[5]|max_length[255]',
            'event_date' => 'required|valid_date',
            'image_file' => 'max_size[image_file,2048]|is_image[image_file]|mime_in[image_file,image/png,image/jpeg,image/webp]', 
            'description' => 'permit_empty|max_length[5000]'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'event_date' => $this->request->getPost('event_date'),
            'description' => $this->request->getPost('description'),
        ];

        $oldImagePath = $this->request->getPost('old_image_path');
        $img = $this->request->getFile('image_file');

        if ($img && $img->isValid() && !$img->hasMoved()) {
            // 1. Ada file baru. Pindahkan file baru.
            $newName = $img->getRandomName();
            $img->move($this->uploadPath, $newName);
            
            // 2. Set path baru untuk database
            $data['image_url'] = 'uploads/events/' . $newName;

            // 3. Hapus file gambar lama jika ada
            $oldFilePath = $this->uploadPath . basename($oldImagePath);
            if ($oldImagePath && file_exists($oldFilePath)) {
                @unlink($oldFilePath);
            }
        } else {
            // Tidak ada file baru, gunakan path gambar lama dari hidden input
            $data['image_url'] = $oldImagePath;
        }

        if ($this->eventModel->update($id, $data)) {
            
            // === PERUBAHAN DI SINI (UPDATE) ===
            // Arahkan KEMBALI ke halaman form yang sama dengan pesan sukses
            return redirect()->back()->with('message', 'Event berhasil diperbarui.');
            // ==================================

        } else {
            return redirect()->back()->withInput()->with('errors', ['Gagal memperbarui data di database.']);
        }
    }

    /**
     * Menghapus event.
     */
    public function delete($id = null)
    {
        $event = $this->eventModel->find($id);
        if (!$event) {
            return redirect()->to(route_to('admin.events.index'))->with('error', 'Event tidak ditemukan.');
        }

        $imagePath = $event['image_url'];

        // Hapus data dari database
        if ($this->eventModel->delete($id)) {
            
            // Hapus file gambarnya dari 'public/uploads/events/'
            $filePath = $this->uploadPath . basename($imagePath);
            if ($imagePath && file_exists($filePath)) {
                @unlink($filePath);
            }
            
            return redirect()->to(route_to('admin.events.index'))->with('message', 'Event berhasil dihapus.');
        } else {
            return redirect()->to(route_to('admin.events.index'))->with('error', 'Gagal menghapus event.');
        }
    }
}


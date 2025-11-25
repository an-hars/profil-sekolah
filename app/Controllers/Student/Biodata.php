<?php namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\StudentModel; 

class Biodata extends BaseController
{
    protected $studentModel;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
        helper(['form']); // Load form helper
    }

    /**
     * Menampilkan form biodata.
     * Pengguna bisa mengedit data yang sudah ada.
     */
    public function index()
    {
        // 1. HAPUS baris dd() agar halaman muncul normal
        // dd(session()->get()); 

        // 2. Gunakan 'id' sesuai session login Anda
        $userId = session()->get('id'); 
        
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'Sesi tidak valid.');
        }

        // Cari data siswa yang sudah ada berdasarkan user_id
        $studentData = $this->studentModel->where('user_id', $userId)->first();

        $data = [
            'pageTitle' => 'Lengkapi Biodata Siswa',
            'student' => $studentData ?? [], // Kirim data siswa (kosong jika belum ada)
            'validation' => \Config\Services::validation() // Kirim validation service
        ];

        return view('users/biodata_form', $data);
    }

    /**
     * Memproses penyimpanan data biodata.
     * Bisa insert (jika belum ada) atau update (jika sudah ada).
     */
    public function save()
    {
        // 3. PERBAIKAN PENTING DI SINI:
        // Ganti 'user_id' menjadi 'id' agar sesuai dengan session login
        $userId = session()->get('id');

        if (!$userId) {
            return redirect()->to('/login')->with('error', 'Sesi tidak valid.');
        }

        // 1. Aturan Validasi
        $rules = [
            'full_name'=> 'required|string|max_length[255]',
            'nisn' => 'permit_empty|string|max_length[50]', // Boleh kosong
            'class' => 'permit_empty|string|max_length[50]', // Boleh kosong
        ];

        if (! $this->validate($rules)) {
            // Jika validasi gagal, kembali ke form dengan error
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Data dari Form
        $dataToSave = [
            'user_id' => $userId, // Pastikan user_id selalu terhubung ke ID User yang login
            'full_name' => $this->request->getPost('full_name'),
            'nisn' => $this->request->getPost('nisn'),
            'class' => $this->request->getPost('class'),
        ];

        // 3. Cek apakah data siswa sudah ada untuk user ini
        $existingStudent = $this->studentModel->where('user_id', $userId)->first();

        try {
            if ($existingStudent) {
                // Jika sudah ada, UPDATE data berdasarkan ID siswa
                $this->studentModel->update($existingStudent['id'], $dataToSave);
                session()->setFlashdata('success', 'Biodata berhasil diperbarui!');
            } else {
                // Jika belum ada, INSERT data baru
                $this->studentModel->insert($dataToSave);
                session()->setFlashdata('success', 'Biodata berhasil disimpan!');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error saving student biodata: ' . $e->getMessage());
            session()->setFlashdata('error', 'Terjadi kesalahan saat menyimpan biodata.');
            return redirect()->back()->withInput();
        }

        // Redirect kembali ke halaman biodata
        return redirect()->to('/student/biodata'); 
    }
}
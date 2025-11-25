<?php

namespace App\Controllers;

// PENTING: Pastikan semua Model ini di-'use' (dimuat)
use App\Models\EventModel;
use App\Models\TeacherModel;
use App\Models\ProjectModel;
use App\Models\FacultyModel;

class Home extends BaseController
{
    /**
     * Ini adalah fungsi yang dipanggil saat homepage dibuka.
     */
    public function index()
    {
        // 1. Buat "instance" dari setiap model
        $eventModel   = new EventModel();
        $teacherModel = new TeacherModel();
        $projectModel = new ProjectModel();
        $facultyModel = new FacultyModel();

        // --- TAMBAHAN BARU: AMBIL KONTEN DINAMIS DARI DATABASE ---
        // Kita tidak pakai Model khusus untuk ini agar lebih cepat, langsung query ke tabel
        $db = \Config\Database::connect();
        
        // Cek apakah tabel site_contents ada untuk menghindari error jika belum dibuat
        if ($db->tableExists('site_contents')) {
            $queryContent = $db->table('site_contents')->get()->getResultArray();
            
            // Ubah format dari baris database menjadi array sederhana: [ 'key' => 'value' ]
            // Contoh: $content['hero_bg'] akan berisi 'santri.jfif'
            $content = [];
            foreach ($queryContent as $row) {
                $content[$row['content_key']] = $row['content_value'];
            }
        } else {
            // Fallback jika tabel belum dibuat (agar website tidak crash)
            $content = []; 
        }
        // ---------------------------------------------------------

        // 2. Siapkan array $data untuk dikirim ke view
        $data = [
            'pageTitle' => 'Homepage Universitas',
            
            // Kirim data konten dinamis ke view
            'content' => $content, 

            // 3. Ambil data dari database menggunakan Model
            //    Saya mengambil 3 event terbaru berdasarkan tanggal
            'events' => $eventModel->orderBy('event_date', 'ASC')->findAll(3),
            
            //    Ambil 4 guru
            'teachers' => $teacherModel->findAll(4),
            
            //    Ambil 3 proyek (atau 6, sesuaikan)
            'projects' => $projectModel->findAll(3),
            
            //    Ambil semua fakultas (atau 3)
            'faculties' => $facultyModel->findAll(3)
        ];
        
        // 4. Kirim semua data di atas ke view 'users/homepage'
        //    Pastikan path view-nya sesuai dengan struktur folder Anda ('users/homepage' atau 'homepage')
        return view('users/homepage', $data);
    }
}
<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\FacultyModel;
use App\Models\TeacherModel;
use App\Models\ProjectModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // 1. INSTANCE MODELS
        $eventModel   = new EventModel();
        $facultyModel = new FacultyModel();
        $teacherModel = new TeacherModel();
        $projectModel = new ProjectModel();
        
        // 2. AMBIL KONTEN DINAMIS DARI DATABASE (BAGIAN INI YANG KURANG)
        $db = \Config\Database::connect();
        
        // Kita siapkan array default dulu agar tidak error jika tabel kosong
        $content = [];
        
        // Cek tabel dan ambil datanya
        if ($db->tableExists('site_contents')) {
            $queryContent = $db->table('site_contents')->get()->getResultArray();
            
            // Loop data dari database dan masukkan ke variabel $content
            // Hasilnya nanti: $content['accreditation_title'] = "Isi dari DB..."
            foreach ($queryContent as $row) {
                $content[$row['content_key']] = $row['content_value'];
            }
        }

        // 3. SIAPKAN DATA ($data)
        $data = [
            'title'    => 'Dashboard Pengguna',
            'username' => session()->get('username'),
            'email'    => session()->get('email'),

            // Data dari Models
            'events'    => $eventModel->findAll(),
            'faculties' => $facultyModel->findAll(),
            'teachers'  => $teacherModel->findAll(),
            'projects'  => $projectModel->findAll(),

            // Data Konten (SEKARANG SUDAH DINAMIS)
            // Kita kirim variabel $content yang sudah diisi dari database di atas
            'content'   => $content 
        ];

        return view('users/dashboard', $data);
    }
}
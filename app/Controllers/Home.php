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

        // 2. Siapkan array $data untuk dikirim ke view
        $data = [
            'pageTitle' => 'Homepage Universitas',
            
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
        
        // 4. Kirim semua data di atas ke view 'homepage'
        //    View 'homepage.php' sekarang akan memiliki akses ke variabel $events, $teachers, dll.
        return view('homepage', $data);
    }
}


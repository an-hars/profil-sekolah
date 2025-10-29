<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    // Nama tabel di database Anda
    protected $table = 'student_projects';
    
    protected $primaryKey = 'id';

    // Kolom yang diizinkan
    protected $allowedFields = [
        'title', // Judul proyek
        'image_url',
        'alt_text', // Teks alternatif untuk gambar
    ];
    
    protected $useTimestamps = true;
}


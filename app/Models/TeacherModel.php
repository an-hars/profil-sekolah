<?php

namespace App\Models;

use CodeIgniter\Model;

class TeacherModel extends Model
{
    // Nama tabel di database Anda
    protected $table = 'teachers';
    
    protected $primaryKey = 'id';

    // Kolom yang diizinkan
    protected $allowedFields = [
        'name',
        'position', // Misal: "Dosen Teknik Informatika"
        'image_url',
        'bio', // (Opsional)
    ];
    
    protected $useTimestamps = true;
}

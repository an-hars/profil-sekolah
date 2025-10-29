<?php

namespace App\Models;

use CodeIgniter\Model;

class FacultyModel extends Model
{
    // Nama tabel di database Anda
    protected $table = 'faculties'; 
    
    // Kolom yang diizinkan
    protected $allowedFields = ['name', 'icon_url', 'description'];
}

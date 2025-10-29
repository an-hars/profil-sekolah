<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    // Nama tabel di database Anda
    protected $table = 'events'; 
    
    // Kolom yang diizinkan untuk diisi
    protected $allowedFields = ['title', 'event_date', 'description', 'image_url'];

    // Anda bisa menambahkan pengaturan lain di sini
}

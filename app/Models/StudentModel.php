<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    // Nama tabel di database
    protected $table            = 'students'; 
    
    // Primary key tabel
    protected $primaryKey       = 'id'; 

    // Boleh menggunakan auto-increment
    protected $useAutoIncrement = true;

    // Tipe return (array agar mudah di controller)
    protected $returnType       = 'array'; 
    
    // Apakah menggunakan soft deletes (biasanya tidak perlu untuk siswa)
    protected $useSoftDeletes   = false; 

    // (PENTING!) Kolom yang BOLEH diisi melalui insert/update
    protected $allowedFields    = [
        'user_id',      // Harus ada untuk menghubungkan ke user
        'full_name',    // Harus ada
        'nisn',         // Harus ada (meskipun boleh null di DB)
        'class'         // Harus ada (meskipun boleh null di DB)
    ];

    // Dates (jika tabel Anda punya kolom created_at, updated_at, deleted_at)
    protected $useTimestamps = false; // Set true jika ada kolom timestamp
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    // Validation (Anda bisa tambahkan aturan validasi di sini juga)
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks (jika perlu, misal sebelum insert/update)
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}

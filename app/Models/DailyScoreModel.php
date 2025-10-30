<?php

namespace App\Models;

use CodeIgniter\Model;

class DailyScoreModel extends Model
{
    // Nama tabel di database (Pastikan sesuai)
    protected $table            = 'daily_scores'; 

    // Primary key tabel
    protected $primaryKey       = 'id';

    // Boleh menggunakan auto-increment
    protected $useAutoIncrement = true;

    // Tipe return (array)
    protected $returnType       = 'array';

    // Apakah menggunakan soft deletes 
    protected $useSoftDeletes   = false;

    // (PENTING SEKALI!) Kolom yang BOLEH diisi 
    protected $allowedFields    = [
        'student_id',       // Harus ada
        'activity_date',    // Harus ada
        'activity_code',    // Harus ada
        'score'             // Harus ada
    ];

    // Dates (Set true jika tabel Anda punya created_at, updated_at)
    protected $useTimestamps = true; // Sesuaikan jika nama kolom berbeda
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at'; // Jika pakai soft delete

    // Anda bisa tambahkan validasi di Model jika mau, tapi di Controller sudah cukup
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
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

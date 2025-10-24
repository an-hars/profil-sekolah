<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Konfigurasi dasar Model
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    // Field yang diizinkan untuk diisi
    protected $allowedFields    = ['username', 'email', 'password', 'created_at'];

    // Timestamps
    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    // Aturan Validasi (Opsional, tapi direkomendasikan untuk Model)
    protected $validationRules    = [
        'username'  => 'required|min_length[3]|max_length[30]|is_unique[users.username]',
        'email'     => 'required|valid_email|is_unique[users.email]',
        'password'  => 'required|min_length[8]',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;
    protected $cleanValidationRules = true;

    // Callbacks (Contoh: untuk hashing password otomatis sebelum disimpan)
    protected $allowCallbacks = true;
    // ... Anda bisa menambahkan beforeInsert/beforeUpdate callbacks di sini 
    // untuk memastikan password selalu ter-hash sebelum disimpan.
}

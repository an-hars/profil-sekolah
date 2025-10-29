<?php 

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    // Nama tabel di database
    protected $table      = 'projects';
    
    // Nama primary key
    protected $primaryKey = 'id';

    // Atur field mana saja yang diizinkan untuk diisi (fillable fields)
    protected $allowedFields = [
        'title', 
        'alt_text', 
        'image_url', 
        // Tambahkan user_id jika Anda ingin menandai admin mana yang upload
        // 'user_id', 
    ];

    // Menggunakan timestamps (created_at dan updated_at)
    protected $useTimestamps = true; 
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    // Hapus baris deletedField jika Anda tidak menggunakan Soft Deletes
    // protected $deletedField  = 'deleted_at'; 
    // protected $useSoftDeletes = false; 

    /* * OPTIONAL: Jika Anda ingin menambahkan aturan validasi bawaan di Model, 
     * Anda bisa menaruhnya di sini. Namun, di ProjectController, Anda sudah 
     * melakukan validasi secara manual, jadi ini tidak wajib.
     */
    protected $validationRules = [
        // 'image_url' => 'required', // Contoh
    ];
}
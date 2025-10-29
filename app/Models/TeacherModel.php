<?php namespace App\Models;

use CodeIgniter\Model;

class TeacherModel extends Model
{
    // Nama tabel di database Anda
    protected $table      = 'teachers'; 
    
    protected $primaryKey = 'id';
    // Penting: pastikan auto increment diatur
    protected $useAutoIncrement = true; 

    // Kolom yang diizinkan
    protected $allowedFields = [
        'name',
        'position', 
        'image_url',
        'bio', 
    ]; 
    
    // Pengaturan Timestamp (Diaktifkan oleh Anda, disempurnakan)
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Mengambil daftar guru untuk ditampilkan di halaman depan (Home).
     * Metode ini diperlukan oleh Home Controller untuk menampilkan 4 guru.
     * @param int $limit Jumlah guru yang ingin ditampilkan.
     * @return array
     */
    public function getHomepageTeachers(int $limit = 4)
    {
        // Mengambil data guru, diurutkan berdasarkan nama dan dibatasi (limit)
        return $this->orderBy('name', 'ASC') 
                    ->limit($limit)
                    ->findAll();
    }
}

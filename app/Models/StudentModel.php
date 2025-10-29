<?php namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'username']; // Tambahkan username untuk otentikasi
    protected $returnType = 'array';
    protected $useTimestamps = true;
}

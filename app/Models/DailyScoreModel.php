<?php

namespace App\Models;

use CodeIgniter\Model;

class DailyScoreModel extends Model
{
    // Nama tabel database
    protected $table = 'daily_scores';

    // Kolom Primary Key
    protected $primaryKey = 'id';

    // Izinkan kolom-kolom ini diisi/diperbarui
    protected $allowedFields = ['user_id', 'date', 'activity_code', 'score', 'max_score', 'notes'];

    // Gunakan fitur timestamps
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

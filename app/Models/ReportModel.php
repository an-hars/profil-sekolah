<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    // Kita tidak perlu setup $table, $primaryKey, dll.
    // karena kita akan menggunakan Query Builder manual.

    /**
     * Mengambil data leaderboard (peringkat) berdasarkan rentang tanggal.
     *
     * @param string $startDate (Format: YYYY-MM-DD)
     * @param string $endDate (Format: YYYY-MM-DD)
     * @return array
     */
    public function getLeaderboard($startDate, $endDate)
    {
        // 1. Gunakan Query Builder
        $builder = $this->db->table('daily_scores');
        
        // 2. Pilih kolom yang kita mau:
        //    - Ambil 'full_name' dari tabel 'students'
        //    - JUMLAHKAN('score') dari 'daily_scores' dan beri nama 'total_score'
        $builder->select('students.full_name, SUM(daily_scores.score) as total_score');
        
        // 3. Gabungkan (JOIN) dengan tabel 'students'
        //    dimana 'students.id' sama dengan 'daily_scores.student_id'
        $builder->join('students', 'students.id = daily_scores.student_id');
        
        // 4. Filter (WHERE)
        //    Hanya ambil skor di antara tanggal awal dan akhir
        $builder->where('daily_scores.activity_date >=', $startDate);
        $builder->where('daily_scores.activity_date <=', $endDate);
        
        // 5. Kelompokkan (GROUP BY)
        //    Ini wajib karena kita pakai SUM()
        $builder->groupBy('students.id, students.full_name');
        
        // 6. Urutkan (ORDER BY)
        //    Urutkan berdasarkan 'total_score' secara DESCENDING (tertinggi dulu)
        $builder->orderBy('total_score', 'DESC');
        
        // 7. Ambil hasilnya dan kembalikan
        return $builder->get()->getResultArray();
    }
}

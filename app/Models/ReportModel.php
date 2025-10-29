<?php namespace App\Models;

use CodeIgniter\Model;

/**
 * ReportModel: Mengelola pengambilan data statistik untuk dashboard admin.
 */
class ReportModel extends Model
{
    // Mengambil data akumulasi skor ICB bulanan per siswa.
    public function getMonthlyScoreAccumulation($year, $month)
    {
        $db = \Config\Database::connect();

        // 1. Hitung total skor harian untuk setiap siswa pada bulan yang ditentukan
        $builder = $db->table('daily_activities da');
        $builder->select('da.student_id, SUM(da.score) as total_score, u.username, u.full_name');
        $builder->join('users u', 'u.id = da.student_id');
        $builder->where('u.role', 'student');
        $builder->where('YEAR(da.activity_date)', $year);
        $builder->where('MONTH(da.activity_date)', $month);
        $builder->groupBy('da.student_id, u.username, u.full_name');
        $builder->orderBy('total_score', 'DESC');
        
        $results = $builder->get()->getResultArray();

        // 2. Format data untuk Chart.js
        $labels = []; // Nama Siswa
        $data = [];   // Total Skor
        $backgroundColors = []; // Warna batang

        $colors = [
            '#4c51bf', // Indigo
            '#38a169', // Green
            '#dd6b20', // Orange
            '#e53e3e', // Red
            '#319795', // Teal
            '#065f46', // Dark Green
        ];
        $colorIndex = 0;

        foreach ($results as $row) {
            $name = !empty($row['full_name']) ? $row['full_name'] : $row['username'];
            $labels[] = esc($name);
            $data[] = (int)$row['total_score'];
            $backgroundColors[] = $colors[$colorIndex % count($colors)];
            $colorIndex++;
        }

        return [
            'labels' => $labels,
            'data' => $data,
            'backgroundColor' => $backgroundColors
        ];
    }
}

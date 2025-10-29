<?php namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\DailyScoreModel;
use App\Models\UserModel;
use CodeIgniter\I18n\Time;

class Dailyinput extends BaseController
{
    protected $scoreModel;
    protected $userModel;
    protected $activityMap;

    public function __construct()
    {
        $this->scoreModel = new DailyScoreModel();
        $this->userModel = new UserModel();
        
        // Definisi semua kegiatan dan nilai maksimumnya
        $this->activityMap = [
            'sholat_subuh' => 10, 'sholat_magrib' => 5, 'sholat_dzuhur' => 5, 
            'sholat_ashar' => 5, 'sholat_isya' => 10, 'mengaji_ortu' => 10, 
            'murajaah' => 5, 'shodaqah' => 5, 'bantu_ortu' => 5, 
            'makan_duduk' => 10, 'sikat_gigi' => 10, 'wudhu_sebelum_tidur' => 10, 
            'doa_tidur_bangun' => 10,
        ];
    }
    
    /**
     * Mengambil ID Pengguna dari sesi atau hardcode.
     */
    private function getUserIdFromSession()
    {
        $userId = session()->get('user_id') ?? 1; // Default ke ID 1 untuk testing
        return $userId;
    }

    public function index()
    {
        $userId = $this->getUserIdFromSession(); 
        $user = $this->userModel->find($userId); 
        
        if (!$user) {
             $user = ['name' => 'Budi Santoso (Dummy)'];
        }

        // 1. Tentukan Tanggal Aktivitas (Default: Kemarin)
        $activityDateStr = $this->request->getGet('date') ?? date('Y-m-d', strtotime('-1 day'));
        $activityDate = Time::parse($activityDateStr); 

        // 2. Tentukan Jendela Input (WITA)
        $currentTime = Time::now('Asia/Makassar'); 
        
        // Jendela mulai: Pukul 20:00 pada hari aktivitas
        $inputWindowStart = Time::parse($activityDateStr . ' 08:00:00', 'Asia/Makassar'); 
        
        // Jendela berakhir: Pukul 08:00 pada hari berikutnya
        $activityDatePlusOne = date('Y-m-d', strtotime($activityDateStr . ' +1 day'));
        $inputWindowEnd = Time::parse($activityDatePlusOne . ' 20:00:00', 'Asia/Makassar');

        // Input diizinkan jika waktu saat ini berada di antara start dan end,
        // DAN tanggal yang dipilih BUKAN hari ini
        $isInputAllowed = $currentTime->isAfter($inputWindowStart) && 
                          $currentTime->isBefore($inputWindowEnd) &&
                          $activityDate->toDateString() !== date('Y-m-d'); // Tidak bisa input untuk hari ini

        // 3. Ambil Skor yang Sudah Ada
        $existingScores = $this->scoreModel
                            ->where('user_id', $userId)
                            ->where('date', $activityDateStr)
                            ->findAll();
        
        $data = [
            'isInputAllowed' => $isInputAllowed,
            'activityMap' => $this->activityMap,
            'existingScores' => array_column($existingScores, 'score', 'activity_code'),
            'studentName' => $user['name'] ?? 'Pengguna Tidak Dikenal', 
            'activityDate' => $activityDateStr,
            'deadlineText' => '20:00 WITA hari aktivitas hingga 08:00 WITA hari berikutnya',
        ];

        return view('users/daily_input_form', $data);
    }

    public function submit()
    {
        $userId = $this->getUserIdFromSession(); 
        
        // Ambil Tanggal Aktivitas dari input tersembunyi
        $activityDateStr = $this->request->getPost('activity_date'); 
        if (empty($activityDateStr)) {
            return redirect()->back()->with('error', 'Tanggal aktivitas tidak valid.');
        }

        // Pengecekan Deadline Backend (Disesuaikan dengan logika 20:00 WITA hingga 08:00 WITA)
        $currentTime = Time::now('Asia/Makassar'); 
        
        // Jendela mulai: Pukul 20:00 pada hari aktivitas
        $inputWindowStart = Time::parse($activityDateStr . ' 20:00:00', 'Asia/Makassar'); 
        
        // Jendela berakhir: Pukul 08:00 pada hari berikutnya
        $activityDatePlusOne = date('Y-m-d', strtotime($activityDateStr . ' +1 day'));
        $inputWindowEnd = Time::parse($activityDatePlusOne . ' 08:00:00', 'Asia/Makassar');

        if (!$currentTime->isAfter($inputWindowStart) || !$currentTime->isBefore($inputWindowEnd)) {
             // Pesan error diperbarui agar sesuai dengan logika 20:00 - 08:00
             return redirect()->back()->with('error', 'Input gagal. Anda hanya dapat menginput aktivitas ' . date('d F Y', strtotime($activityDateStr)) . ' antara 20:00 WITA hingga 08:00 WITA hari berikutnya.');
        }

        $post = $this->request->getPost();

        foreach ($this->activityMap as $code => $maxScore) {
            // Ambil skor, pastikan nilainya adalah integer dan dalam batas 0 hingga maxScore
            $score = (int) ($post[$code] ?? 0); 
            $score = max(0, min($maxScore, $score)); // Memastikan skor dalam rentang [0, maxScore]

            $data = [
                'user_id' => $userId,
                'date' => $activityDateStr,
                'activity_code' => $code,
                'score' => $score,
                'max_score' => $maxScore,
            ];
            
            // Cek data yang sudah ada sebelum insert/update
            $existing = $this->scoreModel
                            ->where(['user_id' => $userId, 'date' => $activityDateStr, 'activity_code' => $code])
                            ->first();

            if ($existing) {
                // Update skor jika sudah ada
                $this->scoreModel->update($existing['id'], ['score' => $score]);
            } else {
                // Insert data baru jika belum ada
                $this->scoreModel->insert($data);
            }
        }

        // REDIRECT URL DIPERBARUI KE 'daily-input' (dengan dash)
        return redirect()->to(base_url('student/daily-input?date=' . $activityDateStr))->with('success', 'Input karakter harian untuk tanggal ' . date('d F Y', strtotime($activityDateStr)) . ' berhasil disimpan!');
    }
}

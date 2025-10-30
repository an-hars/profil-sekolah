<?php namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\DailyScoreModel;
// Kita butuh UserModel DAN StudentModel
use App\Models\UserModel;
use App\Models\StudentModel; 
use CodeIgniter\I18n\Time;

class Dailyinput extends BaseController
{
    protected $scoreModel;
    protected $userModel;
    protected $studentModel; 
    protected $activityMap;

    public function __construct()
    {
        $this->scoreModel = new DailyScoreModel();
        $this->userModel = new UserModel();
        $this->studentModel = new StudentModel(); 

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
     * Mengambil ID Pengguna dari sesi.
     */
    private function getUserIdFromSession()
    {
        $userId = session()->get('user_id'); 
        return $userId;
    }

    public function index()
    {
        $userId = $this->getUserIdFromSession(); 
        $studentId = null; // Default null
        $studentName = 'Data Siswa Belum Ada'; // Default name

        // Coba cari data siswa
        $student = $this->studentModel->where('user_id', $userId)->first(); 
        
        if ($student) {
            $studentId = $student['id'];
            $studentName = $student['full_name'] ?? 'Nama Siswa Error';
        } 

        // 1. Tentukan Tanggal Aktivitas (Default: HARI INI)
        // --- PERUBAHAN DEFAULT TANGGAL ---
        $activityDateStr = $this->request->getGet('date') ?? date('Y-m-d'); // Default ke hari ini
        // --- AKHIR PERUBAHAN ---
        
        // 2. Tentukan Jendela Input (WITA) untuk HARI AKTIVITAS (H)
        $currentTime = Time::now('Asia/Makassar'); 
        $inputDayStr = $activityDateStr; // Hari input = Hari aktivitas

        // Jendela mulai: Pukul 04:00 WITA pada HARI H
        $inputWindowStart = Time::parse($inputDayStr . ' 04:00:00', 'Asia/Makassar'); 
        
        // Jendela berakhir: Pukul 20:00 WITA pada HARI H
        $inputWindowEnd = Time::parse($inputDayStr . ' 20:00:00', 'Asia/Makassar'); 

        // Input diizinkan jika waktu saat ini berada DI DALAM jendela HARI H
        $isInputAllowed = $currentTime->isAfter($inputWindowStart) && $currentTime->isBefore($inputWindowEnd);
        
        // 3. Ambil Skor yang Sudah Ada (Hanya jika studentId ada)
        $existingScores = []; // Default array kosong
        if ($studentId !== null) { 
            $scoresData = $this->scoreModel
                ->where('student_id', $studentId) 
                ->where('activity_date', $activityDateStr) 
                ->findAll();
            if ($scoresData) { // Cek jika $scoresData tidak kosong
                 $existingScores = array_column($scoresData, 'score', 'activity_code');
            }
        }
        
        // Nonaktifkan input jika siswa belum ada ATAU di luar jendela waktu
        $finalInputAllowed = ($studentId !== null) && $isInputAllowed; 

        $data = [
            'isInputAllowed' => $finalInputAllowed, 
            'activityMap' => $this->activityMap,
            'existingScores' => $existingScores,
            'studentName' => $studentName, 
            'activityDate' => $activityDateStr,
            'deadlineText' => 'Pukul 04:00 s/d 20:00 WITA pada Hari Aktivitas (' . date('d M Y', strtotime($inputDayStr)) . ')',
            'studentExists' => ($studentId !== null) 
        ];

        return view('users/daily_input_form', $data);
    }

    public function submit()
    {
        $userId = $this->getUserIdFromSession(); 

        // Cari student_id lagi saat submit (PENTING untuk keamanan)
        $student = $this->studentModel->where('user_id', $userId)->first();
        if (!$student) {
            return redirect()->back()->with('error', 'Data siswa tidak ditemukan. Tidak dapat menyimpan skor.');
        }
        $studentId = $student['id']; 
        
        // Ambil Tanggal Aktivitas dari input tersembunyi
        $activityDateStr = $this->request->getPost('activity_date'); 
        if (empty($activityDateStr)) {
            return redirect()->back()->with('error', 'Tanggal aktivitas tidak valid.');
        }

        // Pengecekan Deadline Backend (04:00 - 20:00 WITA HARI H)
        $currentTime = Time::now('Asia/Makassar'); 
        $inputDayStr = $activityDateStr; // Hari input = Hari aktivitas

        // Jendela mulai: Pukul 04:00 WITA pada HARI H
        $inputWindowStart = Time::parse($inputDayStr . ' 04:00:00', 'Asia/Makassar'); 
        
        // Jendela berakhir: Pukul 20:00 WITA pada HARI H
        $inputWindowEnd = Time::parse($inputDayStr . ' 20:00:00', 'Asia/Makassar'); 

        // Pengecekan: Apakah waktu SEKARANG berada DI LUAR jendela HARI H?
        if ($currentTime->isBefore($inputWindowStart) || $currentTime->isAfter($inputWindowEnd)) {
             return redirect()->back()->with('error', 'Input gagal. Anda hanya dapat menginput aktivitas ' . date('d F Y', strtotime($activityDateStr)) . ' pada hari yang sama antara pukul 04:00 hingga 20:00 WITA.');
        }

        $post = $this->request->getPost();
        $insertedOrUpdated = false; // Flag untuk melacak apakah ada perubahan

        foreach ($this->activityMap as $code => $maxScore) {
            if (!isset($post[$code])) continue; // Lewati jika input tidak ada

            $score = (int) ($post[$code]); 
            $score = max(0, min($maxScore, $score)); 

            $data = [
                'student_id' => $studentId, 
                'activity_date' => $activityDateStr, 
                'activity_code' => $code,
                'score' => $score,
            ];
            
            $existing = $this->scoreModel
                ->where([
                    'student_id' => $studentId, 
                    'activity_date' => $activityDateStr, 
                    'activity_code' => $code
                ])
                ->first();

            try {
                if ($existing) {
                    // Update hanya jika skor berbeda
                    if ($existing['score'] != $score) {
                        $this->scoreModel->update($existing['id'], ['score' => $score]);
                        $insertedOrUpdated = true;
                    }
                } else {
                     // Selalu insert jika belum ada
                    $this->scoreModel->insert($data);
                    $insertedOrUpdated = true;
                }
            } catch (\Exception $e) {
                log_message('error', '[ICB Submit] Error saving score for student ' . $studentId . ', date ' . $activityDateStr . ', code ' . $code . ': ' . $e->getMessage());
                // Tetap lanjutkan loop, jangan gagalkan semua karena satu error
            }
        }

        $message = $insertedOrUpdated 
            ? 'Input karakter harian untuk tanggal ' . date('d F Y', strtotime($activityDateStr)) . ' berhasil disimpan/diperbarui!'
            : 'Tidak ada perubahan skor yang disimpan untuk tanggal ' . date('d F Y', strtotime($activityDateStr)) . '.';

        return redirect()->to(base_url('student/daily-input?date=' . $activityDateStr))->with('success', $message);
    }
}


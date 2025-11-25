<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class WebContentController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // Ambil semua data konten dan ubah jadi array asosiatif [key => value]
        $builder = $this->db->table('site_contents');
        $query = $builder->get()->getResultArray();
        
        $contents = [];
        foreach ($query as $row) {
            $contents[$row['content_key']] = $row['content_value'];
        }

        $data = [
            'title' => 'Pengaturan Tampilan Web',
            'contents' => $contents
        ];

        return view('admin/web_content/index', $data);
    }

    public function update()
    {
        // 1. Update Data Teks (Looping input post)
        $textInputs = [
            'accreditation_title', 
            'accreditation_desc', 
            'video_title', 
            'video_url'
        ];

        foreach ($textInputs as $key) {
            $this->updateContent($key, $this->request->getPost($key));
        }

        // 2. Handle Upload Gambar
        $fileInputs = ['hero_bg', 'accreditation_image', 'video_bg'];

        foreach ($fileInputs as $key) {
            $file = $this->request->getFile($key);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Generate nama baru random
                $newName = $file->getRandomName();
                // Pindah ke folder public/images
                $file->move('images', $newName);
                // Update database dengan nama file baru
                $this->updateContent($key, $newName);
            }
        }

        return redirect()->to('/admin/web-content')->with('success', 'Tampilan website berhasil diperbarui!');
    }

    // Fungsi helper private untuk update db
    private function updateContent($key, $value)
    {
        $this->db->table('site_contents')
                 ->where('content_key', $key)
                 ->update(['content_value' => $value]);
    }
}
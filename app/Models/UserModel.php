<?php namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Nama tabel di database
    protected $table      = 'users';
    // Nama primary key
    protected $primaryKey = 'id';

    // Izinkan field-field ini diisi
    protected $allowedFields = ['username', 'full_name', 'phone_number', 'password', 'role']; // DITAMBAH: full_name

    // Gunakan fitur timestamp (created_at dan updated_at)
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at'; // PERBAIKAN: Menghapus duplikasi 'protected'

    // Aturan validasi dasar (bisa diperluas nanti)
    protected $validationRules = [
        'username'     => 'required|alpha_numeric_space|min_length[3]|max_length[30]|is_unique[users.username]',
        'full_name'    => 'required|min_length[5]|max_length[100]', // DITAMBAH: Aturan untuk full_name
        'phone_number' => 'required|numeric|min_length[10]|max_length[15]|is_unique[users.phone_number]',
        'password'     => 'required|min_length[8]',
    ];

    // -------------------------------------------------------------------------
    // HOOKS: Otomatis Hashing Password
    // -------------------------------------------------------------------------

    // Hook yang dipanggil sebelum data dimasukkan atau diperbarui
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    /**
     * Melakukan hashing pada password menggunakan BCRYPT.
     * Dipanggil sebelum insert dan update.
     */
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        }

        return $data;
     }
}

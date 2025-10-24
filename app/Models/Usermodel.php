<?php namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Nama tabel database yang akan digunakan
    protected $table = 'users';

    // Kolom kunci utama (primary key)
    protected $primaryKey = 'id';

    // Format data yang akan dikembalikan: object atau array
    protected $returnType = 'array';

    // Tentukan apakah auto increment digunakan
    protected $useAutoIncrement = true;

    // Kolom yang diperbolehkan untuk diisi atau diperbarui (fillable fields)
    protected $allowedFields = ['username', 'email', 'password', 'is_active'];

    // Atur penggunaan timestamps (created_at dan updated_at)
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Metode untuk mencari pengguna berdasarkan username atau email.
     * @param string $identifier Username, Email, atau Nomor Telepon.
     * @return array|null Data pengguna atau null jika tidak ditemukan.
     */
    public function findUserByIdentifier(string $identifier)
    {
        return $this->where('username', $identifier)
                    ->orWhere('email', $identifier)
                    // Jika Anda ingin mendukung Nomor Telepon, tambahkan orWhere('phone', $identifier)
                    ->first();
    }
}

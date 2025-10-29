<?php namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Nama tabel database yang akan digunakan (Sesuai skema database)
    protected $table = 'users';

    // Kolom kunci utama (primary key)
    protected $primaryKey = 'id';

    // Format data yang akan dikembalikan: array
    protected $returnType = 'array';

    // Tentukan apakah auto increment digunakan
    protected $useAutoIncrement = true;

    // Kolom yang diperbolehkan untuk diisi atau diperbarui (fillable fields)
    // PERBAIKAN: Menghapus 'name' karena tidak ada di tabel database kamu
    protected $allowedFields = ['username', 'email', 'password', 'role', 'is_active'];

    // Menghapus penggunaan soft deletes (sesuai setting default Anda)
    protected $useSoftDeletes = false;
    protected $protectFields = true; // Melindungi field dari mass assignment

    // Atur penggunaan timestamps (created_at dan updated_at)
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Fitur sebelum menyimpan: hash password (Wajib untuk keamanan)
    // Ini sudah benar, biarkan saja
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    /**
     * Hash password sebelum disimpan ke database.
     */
    protected function hashPassword(array $data)
    {
        if (! isset($data['data']['password'])) {
            return $data;
        }

        // Cek jika password adalah hash (saat update tapi tidak ganti password)
        // Jika sudah hash, jangan hash lagi.
        if (strlen($data['data']['password']) >= 60 && strpos($data['data']['password'], '$2y$') === 0) {
            return $data;
        }

        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        
        return $data;
    }

    /**
     * PERBAIKAN NAMA FUNGSI:
     * Mengganti 'findUserByIdentifier' menjadi 'findUserByEmailOrUsername'
     * agar sesuai dengan panggilan di AuthController.
     *
     * @param string $identifier Username atau Email untuk dicari.
     * @return array|null Data pengguna atau null jika tidak ditemukan.
     */
    public function findUserByEmailOrUsername(string $identifier)
    {
        // Mencari di kolom 'username' ATAU 'email'
        return $this->where('username', $identifier)
                    ->orWhere('email', $identifier)
                    ->first();
    }
}

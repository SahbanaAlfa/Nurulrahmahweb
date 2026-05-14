<?php

namespace App\Models;

use CodeIgniter\Model;

class Gurumodel extends Model
{
    protected $table = 'guru';
    protected $primaryKey = 'id_guru';
    protected $allowedFields = ['nama_guru', 'posisi_guru', 'foto_guru'];

    public function search($search)
    {
        return $this->table('guru')->like('nama_guru', $search);
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class Galery_model extends Model
{
    protected $table = 'galery';
    protected $primaryKey = 'galery_id';
    protected $allowedFields = ['galery_title', 'galery_date', 'galery_link', 'galery_jumlah', 'galery_thumnail'];

    public function search($search)
    {
        return $this->table('galery')->like('galery_title', $search);
    }
}

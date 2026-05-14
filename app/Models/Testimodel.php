<?php

namespace App\Models;

use CodeIgniter\Model;

class Testimodel extends Model
{
    protected $table = 'testimoni';
    protected $primaryKey = 'id_testi';
    protected $allowedFields = ['nama_testi', 'murid_testi', 'isi_testi', 'thumnail_testi'];
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsModel extends Model // Ubah menjadi 'NewsModel' (M kapital)
{
    protected $table = 'news';
    protected $primaryKey = 'news_id';
    protected $allowedFields = ['news_title', 'news_date', 'news_text', 'news_image'];

    public function search($search)
    {
        return $this->table('news')->like('news_title', $search);
    }
}
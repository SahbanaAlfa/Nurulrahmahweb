<?php

namespace App\Controllers;

use App\Models\NewsModel;

class News extends BaseController
{
    protected $newsmodel;

    public function __construct()
    {
        $this->newsmodel = new NewsModel();
        helper('text');
    }
    public function news()
    {
        // Memuat file about.php di Views
        $data['news'] = $this->newsmodel->findAll();
        return view('fheader') . view('news', $data) . view('ffooter');
    }
}

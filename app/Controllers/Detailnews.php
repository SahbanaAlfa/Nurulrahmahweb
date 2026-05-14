<?php

namespace App\Controllers;

use App\Models\Newsmodel;
use CodeIgniter\Controller;

class Detailnews extends BaseController
{
    protected $newsmodel;

    public function __construct()
    {
        $this->newsmodel = new NewsModel();

        helper('text');
    }
    public function edit($news_id)
    {
        $news = $this->newsmodel->find($news_id);

        if (!$news) {
            return redirect()->to('/news')->with('error', 'Berita tidak ditemukan.');
        }
        return view('fheader') . view('detailnews', ['news' => [$news]]) . view('ffooter');
    }
}

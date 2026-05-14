<?php

namespace App\Controllers;

use App\Models\NewsModel;
use App\Models\Galery_model;
use App\Models\Testimodel;

class Home extends BaseController
{
    protected $newsModel;
    protected $galeryModel;
    protected $testimodel;

    public function __construct()
    {
        $this->newsModel = new NewsModel();
        $this->testimodel = new Testimodel();
        $this->galeryModel = new Galery_model();
        helper(['text', 'url']);
    }

    public function index()
    {
        // Konfigurasi pagination untuk news

        $perPageNews = 8;

        // Ambil data galeri dengan limit 4 item
        $perPageGalery = 4;

        $data = [
            'news' => $this->newsModel->orderBy('news_id', 'DESC')
                ->paginate($perPageNews, 'news'),
            'newsPager' => $this->newsModel->pager,
            'testi' => $this->testimodel->orderBy('id_testi', 'DESC')
                ->findAll($perPageGalery),
            'galeries' => $this->galeryModel->orderBy('galery_id', 'DESC')
                ->findAll($perPageGalery)
        ];

        return view('fheader', $data) . view('homepage', $data) . view('ffooter');
    }
}

<?php

namespace App\Controllers;

use App\Models\Gurumodel;

class Guru extends BaseController
{
    protected $gurumodel;

    public function __construct()
    {
        $this->gurumodel = new Gurumodel();
        helper('text');
    }
    public function guru()
    {
        $data['guru'] = $this->gurumodel->findAll();
        return view('fheader') . view('guru', $data) . view('ffooter');
    }
}

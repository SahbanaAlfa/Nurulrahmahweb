<?php

namespace App\Controllers;

use App\Models\Gurumodel;

class About extends BaseController
{
    protected $gurumodel;

    public function __construct()
    {
        $this->gurumodel = new Gurumodel();
        helper('text');
    }
    public function about()
    {
        // Memuat file about.php di Views
        $data['guru'] = $this->gurumodel->findAll();
        return view('fheader') . view('about', $data) . view('ffooter');
    }
}

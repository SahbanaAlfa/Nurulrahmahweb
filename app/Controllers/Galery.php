<?php

namespace App\Controllers;

use App\Models\Galery_model;

class Galery extends BaseController
{
    protected $galerymodel;

    public function __construct()
    {
        $this->galerymodel = new Galery_model();
        helper('text');
    }
    public function galery()
    {
        $data['galery'] = $this->galerymodel->orderBy('galery_date', 'DESC')
            ->findAll();
        return view('fheader') . view('galery', $data) . view('ffooter');
    }
}

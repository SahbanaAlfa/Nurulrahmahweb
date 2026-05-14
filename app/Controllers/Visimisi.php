<?php

namespace App\Controllers;

class Visimisi extends BaseController
{

    public function __construct() {}
    public function visimisi()
    {
        return view('fheader') . view('visimisi') . view('ffooter');
    }
}

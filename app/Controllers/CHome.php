<?php

namespace App\Controllers;

class CHome extends BaseController
{
    public function index(): string
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login dulu');
        }
        return  view('dashboard');
    }
}

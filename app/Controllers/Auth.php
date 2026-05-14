<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    protected $model;
    protected $session;

    public function __construct()
    {
        $this->model = new UserModel(); // Inisialisasi model
        $this->session = session(); // Inisialisasi session
        helper(['form']); // Load helper form untuk validasi
    }

    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->get('logged_in')) {
            return redirect()->to(base_url('admin/dasboard'));
        }

        return view('auth/login');
    }

    public function process()
    {
        $rules = [
            'user_name' => 'required',
            'user_password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $username = $this->request->getPost('user_name');
        $password = $this->request->getPost('user_password');

        $user = $this->model->where('user_name', $username)->first();

        if ($user) {
            if (password_verify($password, $user['user_password'])) {
                // Set session data
                $sessionData = [
                    'user_id' => $user['user_id'],
                    'user_name' => $user['user_name'],
                    'user_class' => $user['user_class'],
                    'logged_in' => true
                ];
                $this->session->set($sessionData);

                // Redirect berdasarkan user class
                return $this->redirectBasedOnClass($user['user_class']);
            } else {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Password salah');
            }
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Username tidak ditemukan');
        }
    }

    // Method untuk redirect berdasarkan class user
    protected function redirectBasedOnClass($userClass)
    {
        switch ($userClass) {
            case 'Admin':
                return redirect()->to(base_url('admin/dasboard'));
            case 'Premium':
                return redirect()->to('/premium/dashboard');
            default:
                return redirect()->to(base_url('admin/dasboard'));
        }
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(base_url('auth/login'));
    }
}

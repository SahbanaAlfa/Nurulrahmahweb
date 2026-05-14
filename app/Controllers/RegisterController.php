<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class RegisterController extends Controller
{
    protected $model;

    public function __construct()
    {
        $this->model = new UserModel();
        helper(['form']);
    }

    public function index()
    {
        $data = [
            'title' => 'User Registration',
            'classes' => ['0', '1'] // Contoh kelas user
        ];
        return view('register/index', $data);
    }

    public function store()
    {
        $rules = [
            'user_name' => 'required|min_length[3]|max_length[20]|is_unique[users.user_name]',
            'user_password' => 'required|min_length[8]',
            'password_confirm' => 'matches[user_password]',
            'user_class' => 'required|in_list[0,1]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        $data = [
            'user_name' => $this->request->getPost('user_name'),
            'user_password' => $this->request->getPost('user_password'),
            'user_class' => $this->request->getPost('user_class')
        ];
        $this->model->save([
            'user_name' => $this->request->getPost('user_name'),
            'user_password' => $this->request->getPost('user_password'),
            'user_class' => $this->request->getPost('user_class')
        ]);
        print_r($data);
        die();

        if ($this->model->save($data)) {
            session()->setFlashdata('success', 'Registration successful!');
            return redirect()->to('/login');
        } else {
            // Debug error database
            print_r($this->model->errors());
            die();
        }
        session()->setFlashdata('success', 'Registration successful!');
        return redirect()->to('/login');
    }
}

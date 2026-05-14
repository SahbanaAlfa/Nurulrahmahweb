<?php

namespace App\Controllers;

use App\Models\Galery_model;

class CGalery extends BaseController
{
    protected $Galery_model;

    public function __construct()
    {
        $this->Galery_model = new Galery_model();
        helper('text');
    }
    public function index()
    {
        $search = $this->request->getVar('search');
        if ($search) {
            $galery = $this->Galery_model->search($search);
        } else {
            $galery = $this->Galery_model->orderBy('galery_id', 'DESC');
        }
        $data = [
            'galery'  => $galery->paginate(10, 'galery'),
            'pager' => $this->Galery_model->pager // Tambahkan pager
        ];

        return view('tgalery', $data);
    }

    public function create()
    {
        return view('galery/create');
    }
    public function store()
    {
        helper('date'); // Load date helper

        $model = new Galery_model();
        $validation = \Config\Services::validation();

        $rules = [
            'galery_title' => 'required|min_length[3]',
            'galery_date' => 'required|valid_date',
            'galery_thumnail' => [
                'rules' => 'uploaded[galery_thumnail]|max_size[galery_thumnail,1024]|is_image[galery_thumnail]', // 1024KB = 1MB
                'errors' => [
                    'max_size' => 'Ukuran file thumbnail tidak boleh lebih dari 1MB.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            $errors = $validation->getErrors();
            if (isset($errors['galery_thumnail']) && strpos($errors['galery_thumnail'], 'Ukuran file') !== false) {
                session()->setFlashdata('error', $errors['galery_thumnail']);
            }
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Handle file upload
        $file = $this->request->getFile('galery_thumnail');

        // Validasi tambahan untuk memastikan ukuran file
        if ($file->getSize() > 1048576) { // 1MB dalam bytes
            session()->setFlashdata('error', 'Ukuran file thumbnail tidak boleh lebih dari 1MB.');
            return redirect()->back()->withInput();
        }

        $newName = $file->getRandomName();
        $file->move(FCPATH . 'upload/galery', $newName);

        // Simpan data
        $data = [
            'galery_title' => $this->request->getPost('galery_title'),
            'galery_date' => $this->request->getPost('galery_date'), // Format asli YYYY-MM-DD
            'galery_thumnail' => $newName,
            'galery_link' => $this->request->getPost('galery_link'),
            'galery_jumlah' => $this->request->getPost('galery_jumlah')
        ];

        $model->insert($data);

        return redirect()->to(base_url('/admin/galery'))->with('success', 'Data berhasil disimpan');
    }
    public function delete($id)
    {
        $Galery_model = new Galery_model();

        // Cari data berita
        $Galery = $Galery_model->find($id);
        if (!$Galery) {
            return redirect()->to(base_url('admin/galery'))->with('error', 'Berita tidak ditemukan');
        }

        // Hapus file gambar jika ada
        if ($Galery['galery_thumnail'] && file_exists('upload/galery/' . $Galery['galery_thumnail'])) {
            unlink('upload/galery/' . $Galery['galery_thumnail']);
        }

        // Hapus berita dari database
        $Galery_model->delete($id);

        return redirect()->to(base_url('/admin/galery'))->with('success', 'Berita berhasil dihapus');
    }
    public function edit($id)
    {
        $model = new Galery_model();
        $data = $this->Galery_model->find($id);
        return view('galery/edit',  ['galery' => [$data]]);
    }
    public function update($id)
    {
        $Galery_model = new Galery_model();
        $Galery = $Galery_model->find($id);

        if (!$Galery) {
            return redirect()->to(base_url('/admin/galery'))->with('error', 'Data tidak ditemukan');
        }

        $file = $this->request->getFile('galery_thumnail');
        $Galery_title = $this->request->getPost('galery_title'); // Perbaikan letak deklarasi

        // Cek apakah ada file baru diunggah
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus gambar lama jika ada
            if (!empty($Galery['galery_thumnail']) && file_exists(FCPATH . 'upload/galery/' . $Galery['galery_thumnail'])) {
                unlink(FCPATH . 'upload/galery/' . $Galery['galery_thumnail']);
            }

            // Simpan file baru
            $newName = $file->getRandomName();
            $namafile = $Galery_title . '_' . $newName;
            $file->move(FCPATH . 'upload/galery/', $namafile);
        } else {
            // Jika tidak ada file baru, gunakan file lama
            $namafile = $Galery['galery_thumnail'];
        }

        // Update data
        $Galery_model->update($id, [
            'galery_title' => $Galery_title,
            'galery_link' => $this->request->getPost('galery_link'),
            'galery_date' => $this->request->getPost('galery_date'),
            'galery_thumnail' => $namafile,
            'galery_jumlah' => $this->request->getPost('galery_jumlah')
        ]);

        return redirect()->to(base_url('/admin/galery'))->with('success', 'Berita berhasil diperbarui');
    }
}

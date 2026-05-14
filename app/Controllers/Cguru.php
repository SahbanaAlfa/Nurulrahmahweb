<?php

namespace App\Controllers;

use App\Models\Gurumodel;

class Cguru extends BaseController
{
    protected $gurumodel;

    public function __construct()
    {
        $this->gurumodel = new gurumodel();
        helper('text');
    }
    public function index()
    {
        $search = $this->request->getVar('search');
        if ($search) {
            $guru  = $this->gurumodel->search($search);
        } else {
            $guru  = $this->gurumodel->orderBy('id_guru', 'DESC');
        }
        $data = [
            'guru'  => $guru->paginate(10, 'guru'),
            'pager' => $this->gurumodel->pager // Tambahkan pager
        ];

        return view('tguru', $data);
    }

    public function create()
    {
        return view('guru/create');
    }
    public function store()
    {
        helper('date'); // Load date helper
        $model = new gurumodel();
        $validation = \Config\Services::validation();

        $rules = [
            'nama_guru' => 'required|min_length[3]',
            'foto_guru' => [
                'rules' => 'uploaded[foto_guru]|max_size[foto_guru,1024]|is_image[foto_guru]', // 1024KB = 1MB
                'errors' => [
                    'max_size' => 'Ukuran file foto guru tidak boleh lebih dari 1MB.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            $errors = $validation->getErrors();
            if (isset($errors['foto_guru']) && strpos($errors['foto_guru'], 'Ukuran file') !== false) {
                // Set flashdata untuk alert
                session()->setFlashdata('error', $errors['foto_guru']);
            }
            return redirect()->to(base_url('/admin/guru/create'));
        }

        // Handle file upload
        $file = $this->request->getFile('foto_guru');

        // Validasi tambahan untuk memastikan ukuran file
        if ($file->getSize() > 1048576) { // 1MB dalam bytes
            session()->setFlashdata('error', 'Ukuran file foto guru tidak boleh lebih dari 1MB.');
            return redirect()->to(base_url('/admin/guru'));
        }

        $newName = $file->getRandomName();
        $file->move(FCPATH . 'upload/guru', $newName);

        // Simpan data
        $data = [
            'nama_guru' => $this->request->getPost('nama_guru'),
            'posisi_guru' => $this->request->getPost('posisi_guru'),
            'foto_guru' => $newName,
        ];

        $model->insert($data);

        return redirect()->to(base_url('/admin/guru'))->with('success', 'Data berhasil disimpan');
    }
    public function delete($id)
    {
        $gurumodel = new gurumodel();

        // Cari data berita
        $guru  = $gurumodel->find($id);
        if (!$guru) {
            return redirect()->to(base_url('admin/guru'))->with('error', 'Berita tidak ditemukan');
        }

        // Hapus file gambar jika ada
        if ($guru['foto_guru'] && file_exists('upload/guru/' . $guru['foto_guru'])) {
            unlink('upload/guru/' . $guru['foto_guru']);
        }

        // Hapus berita dari database
        $gurumodel->delete($id);

        return redirect()->to(base_url('/admin/guru'))->with('success', 'Berita berhasil dihapus');
    }
    public function edit($id)
    {
        $model = new gurumodel();
        $data = $this->gurumodel->find($id);
        return view('guru/edit',  ['guru' => [$data]]);
    }
    public function update($id)
    {
        $gurumodel = new gurumodel();
        $guru  = $gurumodel->find($id);

        if (!$guru) {
            return redirect()->to(base_url('/admin/guru'))->with('error', 'Data tidak ditemukan');
        }

        $file = $this->request->getFile('foto_guru');
        $nama_guru = $this->request->getPost('nama_guru'); // Perbaikan letak deklarasi

        // Cek apakah ada file baru diunggah
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus gambar lama jika ada
            if (!empty($guru['foto_guru']) && file_exists(FCPATH . 'upload/guru/' . $guru['foto_guru'])) {
                unlink(FCPATH . 'upload/guru/' . $guru['foto_guru']);
            }

            // Simpan file baru
            $newName = $file->getRandomName();
            $namafile = $nama_guru . '_' . $newName;
            $file->move(FCPATH . 'upload/guru/', $namafile);
        } else {
            // Jika tidak ada file baru, gunakan file lama
            $namafile = $guru['foto_guru'];
        }

        // Update data
        $gurumodel->update($id, [
            'nama_guru' => $nama_guru,
            'isi_guru' => $this->request->getPost('isi_guru'),
            'posisi_guru' => $this->request->getPost('posisi_guru'),
            'foto_guru' => $namafile,
        ]);

        return redirect()->to(base_url('/admin/guru'))->with('success', 'Berita berhasil diperbarui');
    }
}

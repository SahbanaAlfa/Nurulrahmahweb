<?php

namespace App\Controllers;

use App\Models\Testimodel;

class Ctestimoni extends BaseController
{
    protected $testimodel;

    public function __construct()
    {
        $this->testimodel = new testimodel();
        helper('text');
    }
    public function index()
    {
        $search = $this->request->getVar('search');
        if ($search) {
            $testi  = $this->testimodel->search($search);
        } else {
            $testi  = $this->testimodel->orderBy('id_testi', 'DESC');
        }
        $data = [
            'testi'  => $testi->paginate(10, 'testi'),
            'pager' => $this->testimodel->pager // Tambahkan pager
        ];

        return view('ttesti', $data);
    }

    public function create()
    {
        return view('testi/create');
    }
    public function store()
    {
        helper('date'); // Load date helper

        $model = new testimodel();
        $validation = \Config\Services::validation();

        $rules = [
            'nama_testi' => 'required|min_length[3]',
            'thumnail_testi' => 'uploaded[thumnail_testi]|max_size[thumnail_testi,2048]|is_image[thumnail_testi]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(base_url('/admin/galery'));
        }

        // Handle file upload
        $file = $this->request->getFile('thumnail_testi');
        $newName = $file->getRandomName();
        $file->move(FCPATH . 'upload/testi', $newName);

        // Simpan data
        $data = [
            'nama_testi' => $this->request->getPost('nama_testi'),
            'murid_testi' => $this->request->getPost('murid_testi'),
            'thumnail_testi' => $newName,
            'isi_testi' => $this->request->getPost('isi_testi')
        ];

        $model->insert($data);

        return redirect()->to(base_url('/admin/testi'))->with('success', 'Data berhasil disimpan');
    }
    public function delete($id)
    {
        $testimodel = new testimodel();

        // Cari data berita
        $testi  = $testimodel->find($id);
        if (!$testi) {
            return redirect()->to(base_url('admin/testi'))->with('error', 'Berita tidak ditemukan');
        }

        // Hapus file gambar jika ada
        if ($testi['thumnail_testi'] && file_exists('upload/testi/' . $testi['thumnail_testi'])) {
            unlink('upload/testi/' . $testi['thumnail_testi']);
        }

        // Hapus berita dari database
        $testimodel->delete($id);

        return redirect()->to(base_url('/admin/testi'))->with('success', 'Berita berhasil dihapus');
    }
    public function edit($id)
    {
        $model = new testimodel();
        $data = $this->testimodel->find($id);
        return view('testi/edit',  ['testi' => [$data]]);
    }
    public function update($id)
    {
        $testimodel = new testimodel();
        $testi  = $testimodel->find($id);

        if (!$testi) {
            return redirect()->to(base_url('/admin/testi'))->with('error', 'Data tidak ditemukan');
        }

        $file = $this->request->getFile('thumnail_testi');
        $nama_testi = $this->request->getPost('nama_testi'); // Perbaikan letak deklarasi

        // Cek apakah ada file baru diunggah
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus gambar lama jika ada
            if (!empty($testi['thumnail_testi']) && file_exists(FCPATH . 'upload/testi/' . $testi['thumnail_testi'])) {
                unlink(FCPATH . 'upload/testi/' . $testi['thumnail_testi']);
            }

            // Simpan file baru
            $newName = $file->getRandomName();
            $namafile = $nama_testi . '_' . $newName;
            $file->move(FCPATH . 'upload/testi/', $namafile);
        } else {
            // Jika tidak ada file baru, gunakan file lama
            $namafile = $testi['thumnail_testi'];
        }

        // Update data
        $testimodel->update($id, [
            'nama_testi' => $nama_testi,
            'isi_testi' => $this->request->getPost('isi_testi'),
            'murid_testi' => $this->request->getPost('murid_testi'),
            'thumnail_testi' => $namafile,
        ]);

        return redirect()->to(base_url('/admin/testi'))->with('success', 'Berita berhasil diperbarui');
    }
}

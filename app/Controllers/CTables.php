<?php

namespace App\Controllers;

use App\Models\NewsModel;

class CTables extends BaseController
{
    protected $newsmodel;

    public function __construct()
    {
        $this->newsmodel = new NewsModel();
        helper('text');
    }

    public function index()
    {
        $search = $this->request->getVar('search');
        if ($search) {
            $news = $this->newsmodel->search($search);
        } else {
            $news = $this->newsmodel->orderBy('news_id', 'DESC');
        }
        $data = [
            'news'  => $news->paginate(10, 'news'),
            'pager' => $this->newsmodel->pager // Tambahkan pager
        ];

        return view('tables', $data);
    }
    public function create()
    {
        return view('news/create');
    }
    public function store()
    {
        $newsModel = new Newsmodel();
        $file = $this->request->getFile('news_image');
        $news_title = $this->request->getPost('news_title');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $namafile = $news_title . '_' . $newName;
            $file->move(FCPATH . 'upload/news/', $namafile);
        } else {
            $newName = null;
        }

        $newsModel->insert([
            'news_title' => $news_title,
            'news_text' => $this->request->getPost('news_text'),
            'news_image' => $namafile
        ]);

        return redirect()->to(base_url('admin/tables'))->with('success', 'Berita berhasil ditambahkan');
    }
    public function delete($id)
    {
        $newsModel = new Newsmodel();

        // Cari data berita
        $news = $newsModel->find($id);
        if (!$news) {
            return redirect()->to(base_url('tables'))->with('error', 'Berita tidak ditemukan');
        }

        // Hapus file gambar jika ada
        if ($news['news_image'] && file_exists('upload/news/' . $news['news_image'])) {
            unlink('upload/news/' . $news['news_image']);
        }

        // Hapus berita dari database
        $newsModel->delete($id);

        return redirect()->to(base_url('tables'))->with('success', 'Berita berhasil dihapus');
    }
    public function edit($id)
    {
        $model = new NewsModel();
        $data = $this->newsmodel->find($id);
        return view('news/edit',  ['news' => [$data]]);
    }
    public function update($id)
    {
        $newsModel = new NewsModel();
        $news = $newsModel->find($id);

        if (!$news) {
            return redirect()->to(base_url('tables'))->with('error', 'Data tidak ditemukan');
        }

        $file = $this->request->getFile('news_image');
        $news_title = $this->request->getPost('news_title'); // Perbaikan letak deklarasi

        // Cek apakah ada file baru diunggah
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus gambar lama jika ada
            if (!empty($news['news_image']) && file_exists(FCPATH . 'upload/news/' . $news['news_image'])) {
                unlink(FCPATH . 'upload/news/' . $news['news_image']);
            }

            // Simpan file baru
            $newName = $file->getRandomName();
            $namafile = $news_title . '_' . $newName;
            $file->move(FCPATH . 'upload/news/', $namafile);
        } else {
            // Jika tidak ada file baru, gunakan file lama
            $namafile = $news['news_image'];
        }

        // Update data
        $newsModel->update($id, [
            'news_title' => $news_title,
            'news_text' => $this->request->getPost('news_text'),
            'news_image' => $namafile
        ]);

        return redirect()->to(base_url('admin/tables'))->with('success', 'Berita berhasil diperbarui');
    }
}

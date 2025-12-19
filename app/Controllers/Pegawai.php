<?php

namespace App\Controllers;

use App\Models\ModelPegawai;

class Pegawai extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new ModelPegawai();
    }

    // Fungsi untuk menyimpan data
    public function simpan()
    {
        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'bidang' => $this->request->getPost('bidang'),
            'alamat' => $this->request->getPost('alamat'),
        ];

        $insertSuccess = $this->model->insert($data);

        if ($insertSuccess) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Berhasil memasukkan data']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memasukkan data']);
        }
    }

    // Fungsi untuk menampilkan data pegawai dengan pagination dan pencarian
    public function index()
    {
        $katakunci = $this->request->getVar('katakunci');

        if ($katakunci) {
            $data = [
                'pegawai' => $this->model->search($katakunci)->paginate(2, 'page'),
                'pager' => $this->model->pager,
                'katakunci' => $katakunci
            ];
        } else {
            $data = [
                'pegawai' => $this->model->paginate(2, 'page'),
                'pager' => $this->model->pager,
                'katakunci' => ''
            ];
        }

        return view('pegawai_view', $data);
    }

    // Fungsi untuk menampilkan form edit pegawai
    public function edit($id)
    {
        $pegawai = $this->model->find($id);
        return view('edit_pegawai', ['pegawai' => $pegawai]);
    }

    // Fungsi untuk mengupdate data pegawai
    public function update($id)
    {
        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'bidang' => $this->request->getPost('bidang'),
            'alamat' => $this->request->getPost('alamat'),
        ];

        $this->model->update($id, $data);

        return redirect()->to('/pegawai');
    }

    // Fungsi untuk menghapus data pegawai
    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/pegawai');
    }
}
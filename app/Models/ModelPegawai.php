<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelPegawai extends Model
{
    protected $table      = 'pegawai';
    protected $primaryKey = 'id';

    protected $returnType = 'array';
    protected $allowedFields = ['nama', 'email', 'bidang', 'alamat'];

    // Fungsi untuk mencari pegawai berdasarkan kata kunci
    public function search($katakunci = '')
    {
        return $this->like('nama', $katakunci)
                    ->orLike('email', $katakunci)
                    ->orLike('bidang', $katakunci)
                    ->orLike('alamat', $katakunci);
    }

    // Fungsi untuk mendapatkan data pegawai dengan pagination
    public function getPaginatedData()
    {
        return $this->paginate(2); // Menampilkan 2 data per halaman
    }
}
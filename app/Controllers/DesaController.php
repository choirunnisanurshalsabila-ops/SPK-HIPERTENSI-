<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DesaModel;

class DesaController extends BaseController
{
    protected $desaModel;

    public function __construct()
    {
        $this->desaModel = new DesaModel();
        helper(['form']);
    }

    // List Desa dengan pagination + search
    public function index()
    {
        $keyword = $this->request->getVar('keyword');

        $query = $this->desaModel;
        if ($keyword) {
            $query = $query->like('nama_desa', $keyword);
        }

        $data = [
            'title'   => 'Manajemen Desa',
            'desa'    => $query->paginate(10), // tampil 10 per halaman
            'pager'   => $this->desaModel->pager,
            'keyword' => $keyword,
        ];

        return view('desa/index', $data);
    }

    // Form Tambah
    public function create()
    {
        return view('desa/create');
    }

    // Simpan Data
    public function store()
    {
        $this->desaModel->save([
            'nama_desa' => $this->request->getVar('nama_desa'),
        ]);

        return redirect()->to('/desa')->with('success', 'Data desa berhasil ditambahkan');
    }

    // Form Edit
    public function edit($id)
    {
        $data = [
            'desa' => $this->desaModel->find($id)
        ];

        return view('desa/edit', $data);
    }

    // Update Data
    public function update($id)
    {
        $this->desaModel->update($id, [
            'nama_desa' => $this->request->getVar('nama_desa'),
        ]);

        return redirect()->to('/desa')->with('success', 'Data desa berhasil diperbarui');
    }

    // Hapus Data
    public function delete($id)
    {
        $this->desaModel->delete($id);
        return redirect()->to('/desa')->with('success', 'Data desa berhasil dihapus');
    }
}

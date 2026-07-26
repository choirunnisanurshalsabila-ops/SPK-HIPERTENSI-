<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form']);
    }

    // List semua user + search + pagination
    public function index()
    {
        $keyword = $this->request->getGet('q'); // ambil keyword dari query string
        $builder = $this->userModel;

        if ($keyword) {
            $builder = $builder->groupStart()
                ->like('name', $keyword)
                ->orLike('username', $keyword)
                ->orLike('email', $keyword)
                ->orLike('no_hp', $keyword)
                ->orLike('role', $keyword)
                ->groupEnd();
        }

        // Ambil data dengan pagination
        $data['users']   = $builder->paginate(10, 'users'); // tampil 10 per halaman
        $data['pager']   = $this->userModel->pager;         // ambil pager bawaan CI4
        $data['keyword'] = $keyword;

        return view('users/index', $data);
    }



    // Tampilkan form create
    public function create()
    {
        return view('users/create');
    }

    // Proses simpan data baru
    public function store()
    {
        $this->userModel->save([
            'name'     => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT), // hash password
            'email'    => $this->request->getPost('email'),
            'no_hp'    => $this->request->getPost('no_hp'),
            'role'     => $this->request->getPost('role'),
        ]);

        return redirect()->to('/users')->with('success', 'User berhasil ditambahkan');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $data['user'] = $this->userModel->find($id);
        return view('users/edit', $data);
    }

    // Proses update data
    public function update($id)
    {
        $data = [
            'name'     => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'no_hp'    => $this->request->getPost('no_hp'),
            'role'     => $this->request->getPost('role'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/users')->with('success', 'User berhasil diperbarui');
    }

    // Hapus user
    public function delete($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/users')->with('success', 'User berhasil dihapus');
    }
}

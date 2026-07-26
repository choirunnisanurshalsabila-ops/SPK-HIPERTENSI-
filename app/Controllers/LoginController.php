<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class LoginController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    // Tampilkan form login
    public function index()
    {
        // Cek apakah user sudah login
        if (session()->get('isLoggedIn')) {
            $role = session()->get('role');
            if ($role == 'admin') {
                return redirect()->to('/dashboard');
            } elseif ($role == 'pj') {
                return redirect()->to('/dashboard-pj');
            }
        }

        // Jika belum login, tampilkan halaman login
        return view('login/index');
    }

    // Proses login
    public function auth()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Simpan session
            session()->set([
                'isLoggedIn' => true,
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'name'       => $user['name'],
                'role'       => $user['role']
            ]);

            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                return redirect()->to('/dashboard');
            } elseif ($user['role'] === 'pj') {
                return redirect()->to('/dashboard-pj');
            } else {
                // Jika role lain, bisa redirect ke halaman default
                return redirect()->to('/');
            }
        } else {
            return redirect()->back()->with('error', 'Username atau password salah');
        }
    }


    // Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Berhasil logout');
    }
}

<?php

namespace App\Controllers;

class HomeController extends BaseController
{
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
        // Tampilkan view home.php
        return view('home'); // sesuaikan nama file view
    }
}

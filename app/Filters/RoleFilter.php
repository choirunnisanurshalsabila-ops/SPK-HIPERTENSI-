<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Filter sebelum request dijalankan
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Jika ada argument role, cek role
        if ($arguments) {
            $userRole = $session->get('role');

            // arguments bisa array misal ['admin','pj']
            if (!in_array($userRole, $arguments)) {
                // role tidak sesuai, redirect ke dashboard atau tampil error
                return redirect()->to('/')->with('error', 'Anda tidak memiliki akses');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak perlu
    }
}

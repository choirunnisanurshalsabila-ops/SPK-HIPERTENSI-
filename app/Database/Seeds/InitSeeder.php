<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitSeeder extends Seeder
{
    public function run()
    {
        // Akun Editor (akses seperti admin)
        $this->db->table('users')->insert([
            'name'       => 'Administrator',
            'username'   => 'admin',
            'password'   => password_hash('admin123', PASSWORD_DEFAULT),
            'email'      => 'admin@example.com',
            'no_hp'      => '081234567890',
            'role'       => 'editor',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // Akun Viewer (akses lihat saja)
        $this->db->table('users')->insert([
            'name'       => 'Petugas P2PTM',
            'username'   => 'viewer',
            'password'   => password_hash('viewer123', PASSWORD_DEFAULT),
            'email'      => 'viewer@example.com',
            'no_hp'      => '081298765432',
            'role'       => 'viewer',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

    }
}

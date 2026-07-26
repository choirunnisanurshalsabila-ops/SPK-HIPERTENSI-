<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $allowedFields    = [
        'name', 'username', 'password', 'email', 'no_hp', 'role'
    ];

    protected $useTimestamps = true; // otomatis isi created_at & updated_at
    protected $returnType     = 'array';
}

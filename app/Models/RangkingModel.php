<?php

namespace App\Models;

use CodeIgniter\Model;

class RangkingModel extends Model
{
    protected $table      = 'rangking';       // nama tabel
    protected $primaryKey = 'id';             // primary key
    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'desa_id',
        'semester',
        'tahun',
        'utility',
        'created_at'
    ];

    // Jika ingin otomatis timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // tidak ada updated_at
    protected $deletedField  = ''; // tidak ada deleted_at

    // Relasi dengan desa
    public function withDesa()
    {
        return $this->select('rangking.*, desa.nama_desa')
                    ->join('desa', 'desa.id = rangking.desa_id');
    }
}

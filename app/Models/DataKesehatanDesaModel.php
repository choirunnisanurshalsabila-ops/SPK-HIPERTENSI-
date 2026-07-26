<?php

namespace App\Models;

use CodeIgniter\Model;

class DataKesehatanDesaModel extends Model
{
    protected $table            = 'data_kesehatan_desa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'desa_id',
        'semester',
        'tahun',
        'bulan',
        'obesitas',
        'merokok',
        'kurang_aktivitas_fisik',
        'konsumsi_garam_berlebih',
        'konsumsi_lemak_berlebih',
        'konsumsi_alkohol',
        'hipertensi',       // kolom baru
        'total_pasien'      // kolom baru
    ];

    // timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validasi opsional
    protected $validationRules = [
        'desa_id'       => 'required|integer',
        'semester'      => 'required|in_list[1,2]',
        'tahun'         => 'required|numeric|min_length[4]|max_length[4]',
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;

    // Relasi ke tabel desa
    public function withDesa()
    {
        return $this->select('data_kesehatan_desa.*, desa.nama_desa as nama_desa')
            ->join('desa', 'desa.id = data_kesehatan_desa.desa_id');
    }
}

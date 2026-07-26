<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RangkingModel;
use App\Models\DataKesehatanDesaModel;

class RangkingPjController extends BaseController
{
    protected $kesehatanModel;
    protected $rangkingModel;

    public function __construct()
    {
        $this->kesehatanModel = new DataKesehatanDesaModel();
        $this->rangkingModel = new RangkingModel();
    }

    public function index()
    {
        // Ambil filter GET
        $semester = $this->request->getGet('semester');
        $tahun    = $this->request->getGet('tahun');

        // Ambil semua tahun yang ada di tabel rangking untuk dropdown
        $tahunList = $this->rangkingModel->select('tahun')->distinct()->orderBy('tahun', 'DESC')->findAll();
        $tahunList = array_column($tahunList, 'tahun');

        // Query ranking
        $builder = $this->rangkingModel->withDesa()->orderBy('utility', 'DESC');

        if ($semester) {
            $builder->where('semester', $semester);
        }
        if ($tahun) {
            $builder->where('tahun', $tahun);
        }

        $rangking = $builder->findAll();

        return view('rangkingpj/index', [
            'rangking' => $rangking,
            'semester' => $semester,
            'tahun' => $tahun,
            'tahunList' => $tahunList
        ]);
    }
    public function print()
    {
        $semester = $this->request->getGet('semester');
        $tahun    = $this->request->getGet('tahun');

        if (!$semester || !$tahun) {
            return redirect()->to('/rangking');
        }

        // Ambil data rangking + relasi desa
        $rangking = $this->rangkingModel->withDesa()
            ->where('semester', $semester)
            ->where('tahun', $tahun)
            ->orderBy('utility', 'DESC')
            ->findAll();
        $kesehatan = $this->kesehatanModel
            ->select('
        desa.nama_desa,
        data_kesehatan_desa.desa_id, 
        data_kesehatan_desa.semester, 
        data_kesehatan_desa.tahun, 
        SUM(data_kesehatan_desa.obesitas) as obesitas,
        SUM(data_kesehatan_desa.merokok) as merokok,
        SUM(data_kesehatan_desa.kurang_aktivitas_fisik) as kurang_aktivitas_fisik,
        SUM(data_kesehatan_desa.konsumsi_garam_berlebih) as konsumsi_garam_berlebih,
        SUM(data_kesehatan_desa.konsumsi_lemak_berlebih) as konsumsi_lemak_berlebih,
        SUM(data_kesehatan_desa.konsumsi_alkohol) as konsumsi_alkohol,
        SUM(data_kesehatan_desa.hipertensi) as hipertensi,
        SUM(data_kesehatan_desa.total_pasien) as total_pasien
    ')
            ->join('desa', 'desa.id = data_kesehatan_desa.desa_id')
            ->where('data_kesehatan_desa.semester', $semester)
            ->where('data_kesehatan_desa.tahun', $tahun)
            ->groupBy('data_kesehatan_desa.desa_id, data_kesehatan_desa.semester, data_kesehatan_desa.tahun')
            ->findAll();



        return view('rangkingpj/print', [
            'rangking'   => $rangking,
            'kesehatan'  => $kesehatan,
            'semester'   => $semester,
            'tahun'      => $tahun
        ]);
    }
}

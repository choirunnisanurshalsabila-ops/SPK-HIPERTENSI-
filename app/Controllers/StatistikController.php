<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DataKesehatanDesaModel;
use App\Models\RangkingModel;
use App\Models\DesaModel;

class StatistikController extends BaseController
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

        // Cek apakah user sudah login
        if (session()->get('isLoggedIn')) {
            $role = session()->get('role');
            if ($role == 'admin') {
                return redirect()->to('/dashboard');
            } elseif ($role == 'pj') {
                return redirect()->to('/dashboard-pj');
            }
        }
        // Ambil input dari GET (misalnya ?semester=1&tahun=2024)
        $semester = $this->request->getGet('semester');
        $tahun    = $this->request->getGet('tahun');

        // kalau kosong, pakai default
        if (empty($tahun)) {
            // ambil tahun terbaru dari tabel data_kesehatan_desa
            $tahun = $this->kesehatanModel
                ->select('MAX(tahun) as max_tahun')
                ->first()['max_tahun'] ?? date('Y');
        }

        if (empty($semester)) {
            $semester = 1;
        }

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

        // Ambil data rangking (utility per desa)
        $rangking = $this->rangkingModel
            ->withDesa()
            ->where('rangking.semester', $semester)
            ->where('rangking.tahun', $tahun)
            ->orderBy('utility', 'DESC') // urutkan dari terbesar ke kecil
            ->findAll();

        return view('statistik/index', [
            'kesehatan' => $kesehatan,
            'rangking'  => $rangking,
            'semester'  => $semester,
            'tahun'     => $tahun
        ]);
    }
}

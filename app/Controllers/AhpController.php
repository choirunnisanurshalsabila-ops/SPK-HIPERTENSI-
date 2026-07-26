<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DataKesehatanDesaModel;
use App\Models\RangkingModel;

class AhpController extends BaseController
{
    protected $kesehatanModel;
    protected $rangkingModel;

    public function __construct()
    {
        $this->kesehatanModel = new DataKesehatanDesaModel();
        $this->rangkingModel  = new RangkingModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $semester = $this->request->getGet('semester');
        $tahun    = $this->request->getGet('tahun');

        // Ambil data kesehatan sesuai filter jika ada
        // Ambil data kesehatan per desa, semester, tahun dengan SUM kriteria
        $builder = $this->kesehatanModel
            ->select('desa.id as desa_id, desa.nama_desa, data_kesehatan_desa.semester, data_kesehatan_desa.tahun');

        $kriteria = [
            'obesitas',
            'merokok',
            'kurang_aktivitas_fisik',
            'konsumsi_garam_berlebih',
            'konsumsi_lemak_berlebih',
            'konsumsi_alkohol'
        ];

        // loop buat SUM setiap kriteria
        foreach ($kriteria as $field) {
            $builder->select("SUM($field) as $field");
        }

        $dataKesehatan = $builder
            ->join('desa', 'desa.id = data_kesehatan_desa.desa_id')
            ->when($semester, fn($q) => $q->where('data_kesehatan_desa.semester', $semester))
            ->when($tahun, fn($q) => $q->where('data_kesehatan_desa.tahun', $tahun))
            ->groupBy('desa.id, data_kesehatan_desa.semester, data_kesehatan_desa.tahun')
            ->findAll();


        // Jika semester/tahun belum dipilih atau data kosong, tampilkan view dengan pesan
        if (!$semester || !$tahun || empty($dataKesehatan)) {
            return view('ahp/index', [
                'weights' => [],
                'lambdaMax' => null,
                'CI' => null,
                'CR' => null,
                'kriteria' => [],
                'normalized' => [],
                'rowSums' => [],
                'weightVector' => [],
                'jumlahPerBaris' => [],
                'hasilPembagian' => [],
                'smartRanking' => [],
                'semester' => $semester,
                'tahun' => $tahun,
                'error' => !$semester || !$tahun
                    ? 'Silakan pilih semester dan tahun terlebih dahulu.'
                    : 'Data untuk periode ini belum tersedia.'
            ]);
        }

        // Kriteria AHP
        $kriteria = [
            'obesitas',
            'merokok',
            'kurang_aktivitas_fisik',
            'konsumsi_garam_berlebih',
            'konsumsi_lemak_berlebih',
            'konsumsi_alkohol'
        ];

        // Matriks perbandingan berpasangan (contoh)
        $pairwise = [
            [1, 5, 7, 1 / 3, 1, 5],
            [1 / 5, 1, 3, 1 / 5, 1 / 5, 3],
            [1 / 7, 1 / 3, 1, 1 / 7, 1 / 5, 1],
            [3, 5, 7, 1, 3, 5],
            [1, 5, 5, 1 / 3, 1, 5],
            [1 / 5, 1 / 3, 1, 1 / 5, 1 / 5, 1]
        ];

        $n = count($kriteria);

        // Normalisasi kolom
        $colSum = array_fill(0, $n, 0);
        foreach ($pairwise as $row) {
            foreach ($row as $j => $val) $colSum[$j] += $val;
        }

        $normalized = [];
        $rowSums = [];
        foreach ($pairwise as $i => $row) {
            $rowSums[$i] = 0;
            foreach ($row as $j => $val) {
                $normalized[$i][$j] = $val / $colSum[$j];
                $rowSums[$i] += $normalized[$i][$j];
            }
        }

        // Hitung bobot / eigen vector
        $weights = [];
        $weightVector = [];
        foreach ($normalized as $i => $row) {
            $w = $rowSums[$i] / $n;
            $weights[$kriteria[$i]] = $w;
            $weightVector[$i] = $w;
        }

        // Consistency check
        $jumlahPerBaris = [];
        $hasilPembagian = [];
        for ($i = 0; $i < $n; $i++) {
            $jumlahPerBaris[$i] = 0;
            for ($j = 0; $j < $n; $j++) {
                $jumlahPerBaris[$i] += $pairwise[$i][$j] * $weightVector[$j];
            }
            $hasilPembagian[$i] = $jumlahPerBaris[$i] / $weightVector[$i];
        }
        $lambdaMax = array_sum($hasilPembagian) / $n;
        $CI = ($lambdaMax - $n) / ($n - 1);
        $IR = 1.24; // untuk n=6
        $CR = $CI / $IR;

        // SMART Normalisasi & hitung utility
        $normalizedData = [];
        foreach ($kriteria as $k) {
            $values = array_column($dataKesehatan, $k);
            $maxVal = !empty($values) ? max($values) : 1;
            $minVal = !empty($values) ? min($values) : 0;

            foreach ($dataKesehatan as $i => $desa) {
                $normalizedData[$i][$k] = ($maxVal == $minVal) ? 1 : ($desa[$k] - $minVal) / ($maxVal - $minVal);
            }
        }

        $smartRanking = [];
        foreach ($dataKesehatan as $i => $desa) {
            $utility = 0;
            foreach ($kriteria as $k) $utility += $weights[$k] * $normalizedData[$i][$k];
            $smartRanking[] = [
                'desa_id' => $desa['desa_id'],
                'desa' => $desa['nama_desa'],
                'utility' => $utility
            ];
        }

        // Urut descending berdasarkan utility
        usort($smartRanking, fn($a, $b) => $b['utility'] <=> $a['utility']);

        // Simpan ke tabel Rangking tanpa duplikat
        foreach ($smartRanking as $rank) {
            $exists = $this->rangkingModel
                ->where('desa_id', $rank['desa_id'])
                ->where('semester', $semester)
                ->where('tahun', $tahun)
                ->first();

            if ($exists) {
                // update utility kalau sudah ada
                $this->rangkingModel->update($exists['id'], [
                    'utility'   => $rank['utility'],
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            } else {
                // insert baru kalau belum ada
                $this->rangkingModel->insert([
                    'desa_id'   => $rank['desa_id'],
                    'semester'  => $semester,
                    'tahun'     => $tahun,
                    'utility'   => $rank['utility'],
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
        }


        return view('ahp/index', [
            'weights' => $weights,
            'lambdaMax' => $lambdaMax,
            'CI' => $CI,
            'CR' => $CR,
            'kriteria' => $kriteria,
            'normalized' => $normalized,
            'rowSums' => $rowSums,
            'weightVector' => $weightVector,
            'jumlahPerBaris' => $jumlahPerBaris,
            'hasilPembagian' => $hasilPembagian,
            'smartRanking' => $smartRanking,
            'semester' => $semester,
            'tahun' => $tahun,
            'error' => null
        ]);
    }
}

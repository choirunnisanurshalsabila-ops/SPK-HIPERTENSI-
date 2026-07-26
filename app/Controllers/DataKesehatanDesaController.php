<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DataKesehatanDesaModel;
use App\Models\DesaModel;

class DataKesehatanDesaController extends BaseController
{
    protected $kesehatanModel;
    protected $desaModel;

    public function __construct()
    {
        $this->kesehatanModel = new DataKesehatanDesaModel();
        $this->desaModel = new DesaModel();
        helper(['form', 'url']);
    }

    // Menampilkan daftar data
    public function index()
    {
        $keyword  = $this->request->getVar('keyword');   // nama desa
        $semester = $this->request->getVar('semester');
        $bulan    = $this->request->getVar('bulan');
        $tahun    = $this->request->getVar('tahun');

        $builder = $this->kesehatanModel->withDesa();

        if ($keyword) {
            $builder->like('desa.nama_desa', $keyword);
        }
        if ($semester) {
            $builder->where('semester', $semester);
        }
        if ($bulan) {
            $builder->where('bulan', $bulan);
        }
        if ($tahun) {
            $builder->where('tahun', $tahun);
        }

        $data['kesehatan'] = $builder->paginate(10, 'kesehatan');
        $data['pager']     = $this->kesehatanModel->pager;
        $data['keyword']   = $keyword;
        $data['semester']  = $semester;
        $data['bulan']     = $bulan;
        $data['tahun']     = $tahun;

        return view('kesehatan/index', $data);
    }

    // Form tambah data
    public function create()
    {
        $data['desa'] = $this->desaModel->findAll(); // untuk dropdown desa
        return view('kesehatan/create', $data);
    }

    // Simpan data baru
    public function store()
    {
        $desa_id = $this->request->getPost('desa_id');
        $bulan   = (int)$this->request->getPost('bulan');
        $tahun   = $this->request->getPost('tahun');
        $semester = ($bulan >= 1 && $bulan <= 6) ? '1' : '2';

        // Cek duplikat
        $exists = $this->kesehatanModel
            ->where('desa_id', $desa_id)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'Data untuk desa, bulan, dan tahun ini sudah ada!');
        }

        if (!$this->validate($this->kesehatanModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan data baru
        $this->kesehatanModel->save([
            'desa_id'                  => $desa_id,
            'bulan'                    => $bulan,
            'semester'                 => $semester,
            'tahun'                    => $tahun,
            'obesitas'                 => $this->request->getPost('obesitas'),
            'merokok'                  => $this->request->getPost('merokok'),
            'kurang_aktivitas_fisik'   => $this->request->getPost('kurang_aktivitas_fisik'),
            'konsumsi_garam_berlebih' => $this->request->getPost('konsumsi_garam_berlebih'),
            'konsumsi_lemak_berlebih' => $this->request->getPost('konsumsi_lemak_berlebih'),
            'konsumsi_alkohol'         => $this->request->getPost('konsumsi_alkohol'),
            'hipertensi'               => $this->request->getPost('hipertensi'),
            'total_pasien'             => $this->request->getPost('total_pasien'), // <== baru
        ]);

        return redirect()->to('/kesehatan')->with('success', 'Data kesehatan berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $data['kesehatan'] = $this->kesehatanModel->find($id);
        $data['desa'] = $this->desaModel->findAll();

        if (!$data['kesehatan']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data dengan ID $id tidak ditemukan");
        }

        return view('kesehatan/edit', $data);
    }

    // Update data
    public function update($id)
    {
        $desa_id = $this->request->getPost('desa_id');
        $bulan   = (int)$this->request->getPost('bulan');
        $tahun   = $this->request->getPost('tahun');
        $semester = ($bulan >= 1 && $bulan <= 6) ? '1' : '2';

        $existing = $this->kesehatanModel
            ->where('desa_id', $desa_id)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        if ($existing && $existing['id'] != $id) {
            return redirect()->back()->withInput()->with('error', 'Data untuk desa, bulan, dan tahun ini sudah ada!');
        }

        $this->kesehatanModel->update($id, [
            'desa_id'                  => $desa_id,
            'bulan'                    => $bulan,
            'semester'                 => $semester,
            'tahun'                    => $tahun,
            'obesitas'                 => $this->request->getPost('obesitas'),
            'merokok'                  => $this->request->getPost('merokok'),
            'kurang_aktivitas_fisik'   => $this->request->getPost('kurang_aktivitas_fisik'),
            'konsumsi_garam_berlebih' => $this->request->getPost('konsumsi_garam_berlebih'),
            'konsumsi_lemak_berlebih' => $this->request->getPost('konsumsi_lemak_berlebih'),
            'konsumsi_alkohol'         => $this->request->getPost('konsumsi_alkohol'),
            'hipertensi'               => $this->request->getPost('hipertensi'),
            'total_pasien'             => $this->request->getPost('total_pasien'), // <== baru
        ]);

        return redirect()->to('/kesehatan')->with('success', 'Data kesehatan berhasil diperbarui');
    }

    // Hapus data
    public function delete($id)
    {
        $this->kesehatanModel->delete($id);
        return redirect()->to('/kesehatan')->with('success', 'Data kesehatan berhasil dihapus');
    }
}

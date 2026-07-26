<?= view('layouts/header') ?>
<div class="container mt-4">
    <h2>Tambah Data Kesehatan</h2>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/kesehatan/store" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="desa_id" class="form-label">Desa</label>
            <select name="desa_id" id="desa_id" class="form-select" required>
                <option value="">-- Pilih Desa --</option>
                <?php foreach ($desa as $d): ?>
                    <option value="<?= $d['id'] ?>"><?= esc($d['nama_desa']) ?></option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="bulan" class="form-label">Bulan</label>
            <select name="bulan" id="bulan" class="form-select" required onchange="updateSemester()">
                <option value="">-- Pilih Bulan --</option>
                <?php
                $bulanNames = ['1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April', '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus', '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'];
                foreach ($bulanNames as $num => $name):
                ?>
                    <option value="<?= $num ?>"><?= $name ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="semester" class="form-label">Semester</label>
            <input type="text" name="semester" id="semester" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label for="tahun" class="form-label">Tahun</label>
            <select name="tahun" id="tahun" class="form-select" required>
                <option value="">-- Pilih Tahun --</option>
                <?php
                $currentYear = date('Y');
                for ($i = $currentYear; $i >= $currentYear - 5; $i--):
                ?>
                    <option value="<?= $i ?>"><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="row">
            <?php
            $fields = [
                'obesitas' => 'Obesitas',
                'merokok' => 'Merokok',
                'kurang_aktivitas_fisik' => 'Kurang Aktivitas Fisik',
                'konsumsi_garam_berlebih' => 'Konsumsi Garam Berlebih',
                'konsumsi_lemak_berlebih' => 'Konsumsi Lemak Berlebih',
                'konsumsi_alkohol' => 'Konsumsi Alkohol',
                'hipertensi' => 'Hipertensi',
                'total_pasien' => 'Total Pasien Diperiksa' // field baru
            ];
            foreach ($fields as $name => $label):
            ?>
                <div class="col-md-4 mb-3">
                    <label class="form-label"><?= $label ?></label>
                    <input type="number" name="<?= $name ?>" class="form-control" required>
                </div>
            <?php endforeach ?>
        </div>

        

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="/kesehatan" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
    function updateSemester() {
        const bulan = parseInt(document.getElementById('bulan').value);
        const semesterInput = document.getElementById('semester');
        if (!isNaN(bulan)) {
            semesterInput.value = (bulan >= 1 && bulan <= 6) ? '1' : '2';
        } else {
            semesterInput.value = '';
        }
    }
</script>

<?= view('layouts/footer') ?>

<?= view('layouts/header') ?>
<div class="container mt-4">
    <h2>Edit Data Kesehatan</h2>

    <form action="/kesehatan/update/<?= $kesehatan['id'] ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="desa_id" class="form-label">Desa</label>
            <select name="desa_id" id="desa_id" class="form-select" required>
                <?php foreach ($desa as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= $d['id'] == $kesehatan['desa_id'] ? 'selected' : '' ?>>
                        <?= esc($d['nama_desa']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="bulan" class="form-label">Bulan</label>
            <select name="bulan" id="bulan" class="form-select" required onchange="updateSemester()">
                <option value="">-- Pilih Bulan --</option>
                <?php
                $bulanNames = [
                    '1'=>'Januari','2'=>'Februari','3'=>'Maret','4'=>'April','5'=>'Mei','6'=>'Juni',
                    '7'=>'Juli','8'=>'Agustus','9'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
                ];
                foreach($bulanNames as $num => $name):
                    $selected = ($num == $kesehatan['bulan']) ? 'selected' : '';
                ?>
                    <option value="<?= $num ?>" <?= $selected ?>><?= $name ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="semester" class="form-label">Semester</label>
            <input type="text" name="semester" id="semester" class="form-control" value="<?= esc($kesehatan['semester']) ?>" readonly>
        </div>

        <div class="mb-3">
            <label for="tahun" class="form-label">Tahun</label>
            <select name="tahun" id="tahun" class="form-select" required>
                <option value="">-- Pilih Tahun --</option>
                <?php
                $currentYear = date('Y');
                for ($i = $currentYear; $i >= $currentYear - 5; $i--):
                    $selected = ($i == $kesehatan['tahun']) ? 'selected' : '';
                ?>
                    <option value="<?= $i ?>" <?= $selected ?>><?= $i ?></option>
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
                    'total_pasien' => 'Total Pasien' // field baru
                ];
                foreach ($fields as $name => $label): 
            ?>
            <div class="col-md-4 mb-3">
                <label class="form-label"><?= $label ?></label>
                <input type="number" name="<?= $name ?>" class="form-control" value="<?= esc($kesehatan[$name] ?? '') ?>" required>
            </div>
            <?php endforeach ?>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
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

// Jalankan saat halaman load untuk set semester awal
window.addEventListener('DOMContentLoaded', () => {
    updateSemester();
});
</script>

<?= view('layouts/footer') ?>

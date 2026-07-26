<?= view('layouts/header') ?>

<div class="container mt-4">
    <h2>Penilaian Faktor Resiko Hipertensi</h2>

    <!-- Filter -->
    <form method="get" class="mb-4 row g-3">
        <div class="col-md-3">
            <label for="semester" class="form-label">Semester</label>
            <select name="semester" id="semester" class="form-select">
                <option value="">Pilih Semester</option>
                <option value="1" <?= ($semester == '1') ? 'selected' : '' ?>>1</option>
                <option value="2" <?= ($semester == '2') ? 'selected' : '' ?>>2</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="tahun" class="form-label">Tahun</label>
            <select name="tahun" id="tahun" class="form-select">
                <option value="">Pilih Tahun</option>
                <?php
                $tahunSekarang = date('Y');
                for ($i = 0; $i < 11; $i++):
                    $th = $tahunSekarang - $i;
                ?>
                    <option value="<?= $th ?>" <?= ($tahun == $th) ? 'selected' : '' ?>>
                        <?= $th ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Train Data</button>
        </div>
    </form>


    <?php if ($semester && $tahun): ?>
        <?php if (!empty($smartRanking)): ?>
             <!-- Ranking Desa -->
            <h4>Hasil Ranking</h4>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Nama Desa</th>
                        <th>Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($smartRanking as $i => $desa): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($desa['desa']) ?></td>
                            <td><?= round($desa['utility'], 4) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <!-- Bobot Kriteria -->
            <h4>Bobot Kriteria (Eigen Vector)</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kriteria</th>
                        <th>Bobot</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($weights as $k => $w): ?>
                        <tr>
                            <td><?= ucwords(str_replace('_', ' ', $k)) ?></td>
                            <td><?= round($w, 3) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

           

           
        <?php else: ?>
            <p class="text-muted">Data untuk periode semester <?= $semester ?> tahun <?= $tahun ?> belum tersedia.</p>
        <?php endif; ?>
    <?php else: ?>
        <p class="text-muted">Silakan pilih semester dan tahun untuk menampilkan data.</p>
    <?php endif; ?>


</div>

<?= view('layouts/footer') ?>
<?= view('layouts/header_pj') ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Hasil Akhir Rangking Desa Resiko Hipertensi</h2>
        <?php if($semester && $tahun): ?>
            <a href="<?= base_url("/rangking-pj/print?semester=$semester&tahun=$tahun") ?>" target="_blank" class="btn btn-outline-primary">
                <i class="fa fa-print me-1"></i> Print
            </a>
        <?php endif; ?>
    </div>

    <!-- Filter -->
    <form method="get" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="semester" class="form-label">Semester</label>
            <select name="semester" id="semester" class="form-select">
                <option value="">Pilih Semester</option>
                <option value="1" <?= ($semester=='1')?'selected':'' ?>>1</option>
                <option value="2" <?= ($semester=='2')?'selected':'' ?>>2</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="tahun" class="form-label">Tahun</label>
            <select name="tahun" id="tahun" class="form-select">
                <option value="">Pilih Tahun</option>
                <?php foreach($tahunList as $t): ?>
                    <option value="<?= $t ?>" <?= ($tahun==$t)?'selected':'' ?>><?= $t ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <?php if($semester && $tahun): ?>
        <div class="card shadow-sm">
            <div class="card-body p-3">
                <table class="table table-hover table-bordered mb-0">
                    <thead >
                        <tr>
                            <th>No</th>
                            <th>Nama Desa</th>
                            <th>Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($rangking as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($row['nama_desa']) ?></td>
                                <td><?= round($row['utility'], 3) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <p class="text-center text-muted">Silakan pilih semester dan tahun untuk menampilkan data.</p>
    <?php endif; ?>
</div>

<?= view('layouts/footer_pj') ?>

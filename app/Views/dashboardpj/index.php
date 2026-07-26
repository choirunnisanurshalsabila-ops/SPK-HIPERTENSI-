<?= view('layouts/header_pj') ?>

<div class="container mt-4">
    <h3 class="mb-4">Dashboard Rekap Data Hipertensi Puskesmas Sumberjambe</h3>

    <!-- Filter Form -->
    <form method="get" action="<?= site_url('dashboard-pj') ?>" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="semester" class="form-label">Semester</label>
            <select name="semester" id="semester" class="form-select" required>
                <option value="">-- Pilih Semester --</option>
                <option value="1" <?= ($semester == 1 ? 'selected' : '') ?>>Semester 1</option>
                <option value="2" <?= ($semester == 2 ? 'selected' : '') ?>>Semester 2</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="tahun" class="form-label">Tahun</label>
            <select name="tahun" id="tahun" class="form-select" required>
                <option value="">-- Pilih Tahun --</option>
                <?php
                $currentYear = date('Y');
                for ($i = 0; $i < 10; $i++):
                    $y = $currentYear - $i;
                ?>
                    <option value="<?= $y ?>" <?= ($tahun == $y ? 'selected' : '') ?>>
                        <?= $y ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3 align-self-end">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>


    <!-- Tabel Data -->
    <?php if (!empty($kesehatan)): ?>
        <div class="card-header">
            Detail Kasus Per-desa (Semester <?= esc($semester) ?> Tahun <?= esc($tahun) ?>)
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="text-center align-middle">
                        <tr>
                            <th>Desa</th>
                            <th>Hipertensi</th>
                            <th>Obesitas</th>
                            <th>Merokok</th>
                            <th>Kurang Aktivitas Fisik</th>
                            <th>Konsumsi Garam Berlebih</th>
                            <th>Konsumsi Lemak Berlebih</th>
                            <th>Konsumsi Alkohol</th>
                            <th>Total Pasien</th>
                        </tr>
                    </thead>
                    <tbody class="text-center align-middle">
                        <?php foreach ($kesehatan as $row): ?>
                            <tr>
                                <td style="text-align:left;"><?= esc($row['nama_desa']) ?></td>
                                <td><?= esc($row['hipertensi']) ?></td>
                                <td><?= esc($row['obesitas']) ?></td>
                                <td><?= esc($row['merokok']) ?></td>
                                <td><?= esc($row['kurang_aktivitas_fisik']) ?></td>
                                <td><?= esc($row['konsumsi_garam_berlebih']) ?></td>
                                <td><?= esc($row['konsumsi_lemak_berlebih']) ?></td>
                                <td><?= esc($row['konsumsi_alkohol']) ?></td>
                                <td><?= esc($row['total_pasien']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php elseif ($semester && $tahun): ?>
        <div class="alert alert-warning">Tidak ada data untuk semester <?= esc($semester) ?> tahun <?= esc($tahun) ?>.</div>
    <?php endif; ?>
    <!-- Grafik Hipertensi -->
    <?php if (!empty($kesehatan)): ?>
        <div class="card mb-4 mt-5">
            <div class="card-header">
                Grafik Kasus Hipertensi (Semester <?= esc($semester) ?> Tahun <?= esc($tahun) ?>)
            </div>
            <div class="card-body">
                <canvas id="hipertensiChart" height="100"></canvas>
            </div>
        </div>
    <?php endif; ?>
    <!-- Grafik Faktor Risiko -->
    <?php if (!empty($kesehatan)): ?>
        <div class="card mb-4 mt-5">
            <div class="card-header">
                Grafik Faktor Risiko (Semester <?= esc($semester) ?> Tahun <?= esc($tahun) ?>)
            </div>
            <div class="card-body">
                <canvas id="faktorChart" height="120"></canvas>
            </div>
        </div>
    <?php endif; ?>
    <!-- Tabel Rangking Desa -->
    <?php if (!empty($rangking)): ?>
        <div class="card mt-5">
            <div class="card-header">
                Ranking Resiko (Semester <?= esc($semester) ?> Tahun <?= esc($tahun) ?>)
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Peringkat</th>
                            <th>Desa</th>
                            <th>Utility</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($rangking as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($row['nama_desa']) ?></td>
                                <td><?= number_format($row['utility'], 3) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    <?php if (!empty($kesehatan)): ?>
        const faktorCtx = document.getElementById('faktorChart').getContext('2d');
        const faktorChart = new Chart(faktorCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($kesehatan, 'nama_desa')) ?>,
                datasets: [{
                        label: 'Obesitas',
                        data: <?= json_encode(array_column($kesehatan, 'obesitas')) ?>,
                        backgroundColor: 'rgba(255, 159, 64, 0.6)',
                        borderColor: 'rgba(255, 159, 64, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Merokok',
                        data: <?= json_encode(array_column($kesehatan, 'merokok')) ?>,
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Kurang Aktivitas Fisik',
                        data: <?= json_encode(array_column($kesehatan, 'kurang_aktivitas_fisik')) ?>,
                        backgroundColor: 'rgba(255, 206, 86, 0.6)',
                        borderColor: 'rgba(255, 206, 86, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Konsumsi Garam Berlebih',
                        data: <?= json_encode(array_column($kesehatan, 'konsumsi_garam_berlebih')) ?>,
                        backgroundColor: 'rgba(75, 192, 192, 0.6)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Konsumsi Lemak Berlebih',
                        data: <?= json_encode(array_column($kesehatan, 'konsumsi_lemak_berlebih')) ?>,
                        backgroundColor: 'rgba(153, 102, 255, 0.6)',
                        borderColor: 'rgba(153, 102, 255, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Konsumsi Alkohol',
                        data: <?= json_encode(array_column($kesehatan, 'konsumsi_alkohol')) ?>,
                        backgroundColor: 'rgba(201, 203, 207, 0.6)',
                        borderColor: 'rgba(201, 203, 207, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    <?php endif; ?>

    <?php if (!empty($kesehatan)): ?>
        const ctx = document.getElementById('hipertensiChart').getContext('2d');
        const hipertensiChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($kesehatan, 'nama_desa')) ?>,
                datasets: [{
                    label: 'Jumlah Kasus Hipertensi',
                    data: <?= json_encode(array_column($kesehatan, 'hipertensi')) ?>,
                    backgroundColor: 'rgba(255, 99, 132, 0.6)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    <?php endif; ?>
</script>

<?= view('layouts/footer_pj') ?>
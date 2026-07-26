<?= view('layouts/header_guest') ?>

<div class="container mt-4">
    <h3 class="mb-4">Dashboard Rekap Data Hipertensi Puskesmas Sumberjambe</h3>

    <!-- Filter Form -->
    <form method="get" action="<?= site_url('statistik') ?>" class="row g-3 mb-4">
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

    <!-- Keterangan Detail Data -->
    <?php if (!empty($kesehatan)): ?>
        <div class="mb-3">
            <p>Berikut ini merupakan data detail temuan kasus hipertensi dan faktor risiko hipertensi pada setiap desa di wilayah kerja Puskesmas Sumberjambe.</p>
        </div>

        <!-- Tabel Data -->
        <div class="card mb-4">
            <div class="card-header">
                Detail Kasus Per-desa (Semester <?= esc($semester) ?> Tahun <?= esc($tahun) ?>)
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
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
                            <th>Total Pasien Diperiksa</th>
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

        <!-- Grafik Hipertensi -->
        <?php
        // Cari desa dengan kasus hipertensi tertinggi
        $maxHipertensi = 0;
        $desaTertinggi = '';
        foreach ($kesehatan as $row) {
            if ($row['hipertensi'] > $maxHipertensi) {
                $maxHipertensi = $row['hipertensi'];
                $desaTertinggi = $row['nama_desa'];
            }
        }
        ?>
        <div class="card mb-4">
            <div class="card-header">
                Grafik Kasus Hipertensi (Semester <?= esc($semester) ?> Tahun <?= esc($tahun) ?>)
            </div>
            <div class="card-body">
                <canvas id="hipertensiChart" height="100"></canvas>
                <?php if ($desaTertinggi): ?>
                    <p class="mt-3">
                        Berdasarkan grafik kasus hipertensi di atas, diketahui bahwa Desa <strong><?= esc($desaTertinggi) ?></strong> memiliki jumlah penderita hipertensi tertinggi di wilayah kerja Puskesmas Sumberjambe (<?= esc($maxHipertensi) ?> kasus).
                        Kondisi ini menunjukkan bahwa hipertensi masih menjadi masalah kesehatan serius di masyarakat. Oleh karena itu, diharapkan seluruh masyarakat rutin melakukan pemeriksaan tekanan darah di puskesmas atau posbindu terdekat, menjaga pola makan sehat (kurangi garam dan lemak), berolahraga teratur, serta menghindari kebiasaan merokok dan alkohol untuk menurunkan risiko hipertensi.
                    </p>
                <?php endif; ?>
            </div>
        </div>


        <!-- Grafik Faktor Risiko -->
        <div class="card mb-4">
            <div class="card-header">
                Grafik Faktor Risiko (Semester <?= esc($semester) ?> Tahun <?= esc($tahun) ?>)
            </div>
            <div class="card-body">
                <canvas id="faktorChart" height="120"></canvas>

                <?php
                // Cari faktor dominan
                $faktorList = [
                    'obesitas' => 'Obesitas',
                    'merokok' => 'Merokok',
                    'kurang_aktivitas_fisik' => 'Kurang Aktivitas Fisik',
                    'konsumsi_garam_berlebih' => 'Konsumsi Garam Berlebih',
                    'konsumsi_lemak_berlebih' => 'Konsumsi Lemak Berlebih',
                    'konsumsi_alkohol' => 'Konsumsi Alkohol'
                ];

                $totalFaktor = [];
                foreach ($faktorList as $key => $label) {
                    $totalFaktor[$label] = array_sum(array_column($kesehatan, $key));
                }

                // Urutkan terbesar -> terkecil
                arsort($totalFaktor);
                $faktorDominan = array_key_first($totalFaktor);
                $faktorKeys    = array_keys($totalFaktor);
                $faktorKedua   = $faktorKeys[1] ?? null;
                $faktorKetiga  = $faktorKeys[2] ?? null;
                ?>

                <p class="mt-3">
                    Dari grafik faktor risiko hipertensi di atas terlihat bahwa
                    <strong><?= $faktorDominan ?></strong> merupakan faktor risiko paling dominan di wilayah ini,
                    diikuti oleh <strong><?= $faktorKedua ?></strong> dan <strong><?= $faktorKetiga ?></strong>.
                    Hal ini menunjukkan bahwa perilaku masyarakat sangat berpengaruh terhadap tingginya kasus hipertensi.
                    Masyarakat dihimbau untuk memperbaiki pola hidup dengan mengurangi faktor dominan tersebut,
                    serta menjaga pola makan sehat, olahraga teratur, dan menghindari kebiasaan buruk sebagai langkah pencegahan.
                </p>
            </div>
        </div>


        <!-- Tabel Ranking Desa -->
        <?php if (!empty($rangking)): ?>
            <div class="card mt-4 mb-4">
                <div class="card-header">
                    Ranking Risiko (Semester <?= esc($semester) ?> Tahun <?= esc($tahun) ?>)
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Peringkat</th>
                                <th>Desa</th>
                                <th>Nilai Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($rangking as $row): ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td><?= esc($row['nama_desa']) ?></td>
                                    <td><?= number_format($row['utility'], 3) ?></td>
                                </tr>
                                <?php $no++; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <?php
                    // Ambil nama desa peringkat 1,2,3 jika tersedia
                    $first = $rangking[0]['nama_desa'] ?? null;
                    $second = $rangking[1]['nama_desa'] ?? null;
                    $third = $rangking[2]['nama_desa'] ?? null;
                    ?>

                    <p class="mt-3">
                        Berdasarkan hasil perhitungan faktor risiko hipertensi, terlihat bahwa
                        <?php if ($first): ?>Desa <?= esc($first) ?> menempati peringkat pertama dengan nilai risiko tertinggi<?php endif; ?>.
                        <?php if ($second): ?> Disusul Desa <?= esc($second) ?><?php endif; ?>
                            <?php if ($third): ?> dan <?= esc($third) ?><?php endif; ?>.
                                Sementara itu, desa lain walaupun relatif lebih rendah, bukan berarti bebas dari risiko.
                                <br>
                                <strong>Rekomendasi untuk desa dengan risiko tinggi:</strong>
                                lakukan pemeriksaan tekanan darah rutin, kurangi kebiasaan merokok, konsumsi garam, makanan berlemak, alkohol, tingkatkan aktivitas fisik, dan ikuti edukasi kesehatan.
                                <br>
                                <strong>Rekomendasi untuk desa risiko sedang-rendah:</strong>
                                jaga pola makan seimbang, cek kesehatan berkala, dan biasakan gaya hidup sehat.
                    </p>
                </div>
            </div>
        <?php endif; ?>
    <?php elseif ($semester && $tahun): ?>
        <div class="alert alert-warning">Tidak ada data untuk semester <?= esc($semester) ?> tahun <?= esc($tahun) ?>.</div>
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

<?= view('layouts/footer_guest') ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Analisis Wilayah Faktor Resiko Hipertensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 2rem;
        }

        h2 {
            text-align: center;
            margin-bottom: 2rem;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 0.5rem;
            text-align: center;
            vertical-align: middle;
        }

        .kop {
            text-align: center;
            line-height: 1.2;
            margin-bottom: 2rem;
        }

        .kop p {
            margin: 0;
            font-size: 14px;
        }

        @media print {
            body {
                margin: 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- Kop Surat -->
    <!-- Kop Surat dengan Logo -->
    <div class="kop d-flex align-items-center" style="margin-bottom:2rem;">
        <!-- Logo -->
        <div style="flex: 0 0 80px;">
            <img src="<?= base_url('assets/img/logo-kop.png') ?>" alt="Logo Puskesmas" style="width:80px; height:auto;">
        </div>
        <!-- Teks Kop -->
        <div style="flex:1; text-align:center; line-height:1.2; margin-left:10px;">
            <p><strong>PEMERINTAH KABUPATEN JEMBER</strong></p>
            <p><strong>DINAS KESEHATAN</strong></p>
            <p><strong>UPTD PUSKESMAS SUMBERJAMBE</strong></p>
            <p>Jl. Cendrawasih No.02 Cumedak, Sumberjambe, Jember, Jawa Timur 68195</p>
            <p>Telepon (0331) 593712, Pos-el sumberjambepuskesmas@yahoo.com</p>
        </div>
    </div>
    <hr style="border:1px solid #333; margin-top:0.5rem;">


    <h2 style="font-size:18px; font-weight:bold;">LAPORAN ANALISIS WILAYAH FAKTOR RESIKO HIPERTENSI</h2>

    <div class="mb-3 text-start">
        <h6 class="mb-0" style="font-size:14px;">Puskesmas Sumberjambe</h6>
        <h6 class="mb-1" style="font-size:14px;">Periode Semester <?= esc($semester) ?> Tahun <?= esc($tahun) ?></h6>
    </div>

    <!-- Tabel Rekap Faktor Risiko -->
    <?php if (!empty($kesehatan)): ?>
        <h6 class="mt-4 mb-3" style="font-size:14px;">Jumlah temuan berdasarkan skrining</h6>
        <table class="table table-bordered" style="font-size:12px;">
            <thead class="table-light">
                <tr>
                    <th>Desa</th>
                    <th>Jumlah Penderita HT</th>
                    <th>Obesitas</th>
                    <th>Merokok</th>
                    <th>Kurang Aktivitas Fisik</th>
                    <th>Konsumsi Garam Berlebih</th>
                    <th>Konsumsi Lemak Berlebih</th>
                    <th>Konsumsi Alkohol</th>
                    <th>Total Pasien</th>
                </tr>
            </thead>
            <tbody style="font-size:12px; line-height:1;">
                <?php foreach ($kesehatan as $row): ?>
                    <tr>
                        <td><?= esc($row['nama_desa']) ?></td>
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
    <?php endif; ?>

    <!-- Tabel Utility -->
    <?php if (!empty($rangking)): ?>
        <h5 class="mt-4 mb-3" style="font-size:14px;">Hasil ranking wilayah resiko hipertensi</h5>
        <table class="table table-bordered">
            <thead class="table-light" style="font-size:12px;">
                <tr>
                    <th>Desa</th>
                    <th>Nilai Akhir</th>
                    <th>Rangking</th>
                </tr>
            </thead>
            <tbody style="font-size:12px; line-height:1;">
                <?php foreach ($rangking as $i => $row): ?>
                    <tr>
                        <td><?= esc($row['nama_desa']) ?></td>
                        <td><?= round($row['utility'], 3) ?></td>
                        <td><?= $i + 1 ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Kesimpulan wilayah ranking 1 -->
        <p class="mt-3" style="font-size:14px;">
            Wilayah dengan potensi resiko hipertensi pada periode semester
            <?= esc($semester) ?> tahun <?= esc($tahun) ?> adalah
            <strong>desa <?= esc($rangking[0]['nama_desa']) ?></strong>.
        </p>

    <?php else: ?>
        <p class="text-center text-muted">Data tidak tersedia.</p>
    <?php endif; ?>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary">Print Halaman</button>
    </div>

</body>

</html>
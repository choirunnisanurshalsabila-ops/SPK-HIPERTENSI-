<?= view('layouts/header') ?>
<div class="container mt-4">
    <h2>Data Kasus</h2>
    <?php
    $bulanNames = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];
    ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="d-flex justify-content-between mb-3">
        <a href="/kesehatan/create" class="btn btn-primary">+ Tambah Data</a>

        <!-- Wrapper supaya bisa scroll horizontal -->
        <div class="flex-grow-1 ms-2" style="overflow-x: auto; white-space: nowrap;">
            <form action="<?= base_url('kesehatan') ?>" method="get"
                class="d-inline-flex align-items-center gap-2">

                <!-- Nama Desa -->
                <input type="text" name="keyword" class="form-control"
                    placeholder="Cari nama desa..."
                    value="<?= esc($keyword ?? '') ?>">

                <!-- Semester -->
                <select name="semester" class="form-select">
                    <option value="">-- Semester --</option>
                    <option value="1" <?= ($semester ?? '') == '1' ? 'selected' : '' ?>>1</option>
                    <option value="2" <?= ($semester ?? '') == '2' ? 'selected' : '' ?>>2</option>
                </select>

                <!-- Bulan -->
                <select name="bulan" class="form-select">
                    <option value="">-- Bulan --</option>
                    <?php foreach ($bulanNames as $num => $name): ?>
                        <option value="<?= $num ?>" <?= ($bulan ?? '') == $num ? 'selected' : '' ?>>
                            <?= $name ?>
                        </option>
                    <?php endforeach ?>
                </select>

                <!-- Tahun -->
                <select name="tahun" class="form-select">
                    <option value="">-- Tahun --</option>
                    <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                        <option value="<?= $y ?>" <?= ($tahun ?? '') == $y ? 'selected' : '' ?>>
                            <?= $y ?>
                        </option>
                    <?php endfor ?>
                </select>

                <!-- Buttons -->
                <button type="submit" class="btn btn-outline-primary">Filter</button>
                <a href="<?= base_url('kesehatan') ?>" class="btn btn-outline-secondary">Clear</a>
            </form>
        </div>
    </div>

    <div style="overflow-x:auto;">
    <table class="table table-bordered table-hover align-middle">
        <thead class="text-center align-middle">
            <tr>
                <th>No</th>
                <th>Desa</th>
                <th>Semester</th>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Hipertensi</th>
                <th>Obesitas</th>
                <th>Merokok</th>
                <th>Kurang Aktivitas Fisik</th>
                <th>Konsumsi Garam Berlebih</th>
                <th>konsumsi Lemak Berlebih</th>
                <th>Konsumsi Alkohol</th>
                <th>Total Pasien Diperiksa</th> <!-- kolom baru -->
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($kesehatan)): ?>
                <?php $no = 1 + (10 * (($_GET['page_kesehatan'] ?? 1) - 1));
                foreach ($kesehatan as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($row['nama_desa']) ?></td>
                        <td><?= esc($row['semester']) ?></td>
                        <td><?= $bulanNames[$row['bulan']] ?? '-' ?></td>
                        <td><?= esc($row['tahun']) ?></td>
                        <td><?= esc($row['hipertensi']) ?></td>
                        <td><?= esc($row['obesitas']) ?></td>
                        <td><?= esc($row['merokok']) ?></td>
                        <td><?= esc($row['kurang_aktivitas_fisik']) ?></td>
                        <td><?= esc($row['konsumsi_garam_berlebih']) ?></td>
                        <td><?= esc($row['konsumsi_lemak_berlebih']) ?></td>
                        <td><?= esc($row['konsumsi_alkohol']) ?></td>
                        <td><?= esc($row['total_pasien'] ?? '-') ?></td> <!-- tampilkan total pasien -->
                        <td>
                            <a href="/kesehatan/edit/<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="/kesehatan/delete/<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr>
                    <td colspan="14" class="text-center text-muted">Belum ada data</td>
                </tr>
            <?php endif ?>
        </tbody>
    </table>
    </div>

    <div class="d-flex justify-content-end mt-3">
        <?= $pager->links('kesehatan', 'bootstrap_full') ?>
    </div>

</div>
<?= view('layouts/footer') ?>

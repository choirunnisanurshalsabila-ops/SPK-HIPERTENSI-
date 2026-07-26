<?= view('layouts/header') ?>
<div class="container mt-4">
    <h2>Daftar Desa Wilayah Kerja Puskesmas Sumberjambe</h2>


    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="/desa/create" class="btn btn-primary">+ Tambah Desa</a>

        <form method="get" action="/desa" class="d-flex" style="max-width: 300px;">
            <input type="text" name="keyword" value="<?= esc($keyword ?? '') ?>" class="form-control me-2" placeholder="Cari desa...">
            <button type="submit" class="btn btn-outline-primary">Cari</button>
        </form>
    </div>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Desa</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1 + (10 * ($pager->getCurrentPage() - 1)); ?>
            <?php foreach ($desa as $d): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($d['nama_desa']) ?></td>
                    <td>
                        <a href="/desa/edit/<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/desa/delete/<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>
    <div class="d-flex justify-content-end mt-3">
        <?= $pager->links('default', 'bootstrap_full') ?>
    </div>


</div>
<?= view('layouts/footer') ?>
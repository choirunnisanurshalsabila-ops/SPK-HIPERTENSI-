<?= view('layouts/header') ?>
<div class="container mt-4">
    <h2>Daftar User</h2>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="/users/create" class="btn btn-primary">+ Tambah User</a>

        <!-- Form Search -->
        <form method="get" action="/users" class="d-flex" style="max-width: 300px;">
            <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" class="form-control me-2" placeholder="Cari user...">
            <button type="submit" class="btn btn-outline-primary">Cari</button>
        </form>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($users): ?>
                <?php $no = 1; ?>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($user['name']) ?></td>
                    <td><?= esc($user['username']) ?></td>
                    <td><?= esc($user['email']) ?></td>
                    <td><?= esc($user['no_hp']) ?></td>
                    <td><?= esc($user['role']) ?></td>
                    <td>
                        <a href="/users/edit/<?= $user['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/users/delete/<?= $user['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">Tidak ada data ditemukan</td>
                </tr>
            <?php endif ?>
        </tbody>
    </table>
    <div class="d-flex justify-content-end mt-3">
        <?= $pager->links('users', 'bootstrap_full') ?>
    </div>
</div>
</div>
<?= view('layouts/footer') ?>

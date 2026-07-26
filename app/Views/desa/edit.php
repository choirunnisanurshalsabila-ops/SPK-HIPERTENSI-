<?= view('layouts/header') ?>
<div class="container mt-4">
    <h2>Edit Desa</h2>
    <form method="post" action="/desa/update/<?= $desa['id'] ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label>Nama Desa</label>
            <input type="text" name="nama_desa" class="form-control" value="<?= esc($desa['nama_desa']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="/desa" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<?= view('layouts/footer') ?>

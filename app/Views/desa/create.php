<?= view('layouts/header') ?>
<div class="container mt-4">
    <h2>Tambah Desa</h2>
    <form method="post" action="/desa/store">
        <div class="mb-3">
            <label>Nama Desa</label>
            <input type="text" name="nama_desa" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="/desa" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<?= view('layouts/footer') ?>

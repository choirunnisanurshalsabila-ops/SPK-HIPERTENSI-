<?= view('layouts/header') ?>
<div class="container mt-4">
    <h2>Tambah User</h2>
    <form method="post" action="/users/store">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control">
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control">
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control">
                <option value="admin">Admin</option>
                <option value="pj">PJ bidang P2PTM</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="/users" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?= view('layouts/footer') ?>

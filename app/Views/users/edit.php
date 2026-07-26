<?= view('layouts/header') ?>

<div class="container mt-4">
    <h2>Edit User</h2>

    <form action="/users/update/<?= $user['id'] ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" class="form-control" id="name" name="name" 
                   value="<?= esc($user['name']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" 
                   value="<?= esc($user['username']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" 
                   value="<?= esc($user['email']) ?>">
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">No HP</label>
            <input type="text" class="form-control" id="no_hp" name="no_hp" 
                   value="<?= esc($user['no_hp']) ?>">
        </div>

        <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <select class="form-select" id="role" name="role" required>
                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="pj" <?= $user['role'] == 'pj' ? 'selected' : '' ?>>PJ bidang P2PTM</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password (kosongkan jika tidak diubah)</label>
            <input type="password" class="form-control" id="password" name="password">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="/users" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?= view('layouts/footer') ?>

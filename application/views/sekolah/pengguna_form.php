<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0"><?= isset($user) ? 'Edit' : 'Tambah' ?> Pengguna</h4>
    </div>
    <div class="card-body">
        <form action="" method="post">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= isset($user) ? $user->nama : '' ?>" required>
            </div>
            
            <?php if (!isset($user)): ?>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <?php else: ?>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" value="<?= $user->username ?>" disabled>
                <input type="hidden" name="username" value="<?= $user->username ?>">
            </div>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Password <?= isset($user) ? '(Kosongkan jika tidak ingin mengubah)' : '' ?></label>
                <input type="password" name="password" class="form-control" <?= isset($user) ? '' : 'required' ?>>
            </div>

            <div class="mb-3">
                <label class="form-label">Peran</label>
                <select name="peran" class="form-select" id="peran_select" required>
                    <option value="pegawai" <?= (isset($user) && $user->peran == 'pegawai') ? 'selected' : '' ?>>Pegawai</option>
                    <option value="admin_sekolah" <?= (isset($user) && $user->peran == 'admin_sekolah') ? 'selected' : '' ?>>Admin Sekolah</option>
                </select>
            </div>

            <?php if (isset($user)): ?>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status_aktif" class="form-select">
                    <option value="1" <?= $user->status_aktif == 1 ? 'selected' : '' ?>>Aktif</option>
                    <option value="0" <?= $user->status_aktif == 0 ? 'selected' : '' ?>>Non-aktif</option>
                </select>
            </div>
            <?php endif; ?>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="<?= site_url('sekolah/pengguna') ?>" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

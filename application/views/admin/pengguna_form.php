<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary"><?= isset($user) ? 'Edit' : 'Tambah' ?> Pengguna</h2>
        <p class="text-muted mb-0">Kelola informasi pengguna sistem</p>
    </div>
    <a href="<?= site_url('admin/pengguna') ?>" class="btn btn-light border shadow-sm"><i class="bi bi-arrow-left me-2"></i> Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-dashboard">
            <div class="card-header"><?= isset($user) ? 'Edit Data Pengguna' : 'Form Pengguna Baru' ?></div>
            <div class="card-body p-4">
                <form action="" method="post">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= isset($user) ? $user->nama : '' ?>" required placeholder="Masukkan nama lengkap">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Username</label>
                            <?php if (!isset($user)): ?>
                                <input type="text" name="username" class="form-control" required placeholder="Buat username unik">
                            <?php else: ?>
                                <input type="text" class="form-control bg-light" value="<?= $user->username ?>" disabled>
                                <input type="hidden" name="username" value="<?= $user->username ?>">
                                <div class="form-text">Username tidak dapat diubah.</div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" <?= isset($user) ? '' : 'required' ?> placeholder="<?= isset($user) ? 'Kosongkan jika tidak ubah' : 'Masukkan password' ?>">
                            <?php if (isset($user)): ?>
                                <div class="form-text">Biarkan kosong jika tidak ingin mengganti password.</div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Peran Pengguna</label>
                            <select name="peran" class="form-select" id="peran_select" required>
                                <option value="pegawai" <?= (isset($user) && $user->peran == 'pegawai') ? 'selected' : '' ?>>Pegawai</option>
                                <option value="admin_sekolah" <?= (isset($user) && $user->peran == 'admin_sekolah') ? 'selected' : '' ?>>Admin Sekolah</option>
                                <option value="super_admin" <?= (isset($user) && $user->peran == 'super_admin') ? 'selected' : '' ?>>Super Admin</option>
                            </select>
                        </div>

                        <div class="col-md-6" id="sekolah_container">
                            <label class="form-label fw-bold">Asal Sekolah</label>
                            <select name="id_sekolah" class="form-select">
                                <option value="">-- Pilih Sekolah --</option>
                                <?php foreach ($sekolah as $s): ?>
                                    <option value="<?= $s->id_sekolah ?>" <?= (isset($user) && $user->id_sekolah == $s->id_sekolah) ? 'selected' : '' ?>>
                                        <?= $s->nama_sekolah ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Wajib diisi untuk Pegawai dan Admin Sekolah.</div>
                        </div>

                        <?php if (isset($user)): ?>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Status Akun</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status_aktif" id="status1" value="1" <?= $user->status_aktif == 1 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="status1">Aktif</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status_aktif" id="status0" value="0" <?= $user->status_aktif == 0 ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="status0">Non-aktif</label>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="col-12 mt-4 pt-3 border-top text-end">
                            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Simpan Data</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const peranSelect = document.getElementById('peran_select');
    const sekolahContainer = document.getElementById('sekolah_container');

    function checkPeran() {
        // Simple UX: highlight that school is optional for Super Admin
        if (peranSelect.value === 'super_admin') {
             // sekolahContainer.style.opacity = '0.5';
        } else {
             sekolahContainer.style.opacity = '1';
        }
    }
    peranSelect.addEventListener('change', checkPeran);
    checkPeran();
</script>
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0">Buat Sesi Absensi</h4>
    </div>
    <div class="card-body">
        <form action="" method="post">
            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d') ?>">
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mt-3">Sesi Masuk (Check-in)</h5>
                    <div class="mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai_ci" class="form-control" required value="07:00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai_ci" class="form-control" required value="09:00">
                    </div>
                </div>
                <div class="col-md-6">
                    <h5 class="mt-3">Sesi Pulang (Check-out)</h5>
                    <div class="mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai_co" class="form-control" required value="16:00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai_co" class="form-control" required value="18:00">
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Sesi</button>
                <a href="<?= site_url('sekolah/sesi') ?>" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

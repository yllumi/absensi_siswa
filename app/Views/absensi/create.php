<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-plus-circle"></i> <?= $title ?></h2>
            <a href="<?= base_url('/absensi') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= base_url('/absensi') ?>">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control <?= isset($errors['tanggal']) ? 'is-invalid' : '' ?>" 
                                       id="tanggal" name="tanggal" value="<?= old('tanggal', $tanggal) ?>" required>
                                <?php if (isset($errors['tanggal'])): ?>
                                    <div class="invalid-feedback"><?= $errors['tanggal'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>" 
                                        id="status" name="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="hadir" <?= old('status') == 'hadir' ? 'selected' : '' ?>>Hadir</option>
                                    <option value="tidak_hadir" <?= old('status') == 'tidak_hadir' ? 'selected' : '' ?>>Tidak Hadir</option>
                                    <option value="izin" <?= old('status') == 'izin' ? 'selected' : '' ?>>Izin</option>
                                    <option value="sakit" <?= old('status') == 'sakit' ? 'selected' : '' ?>>Sakit</option>
                                </select>
                                <?php if (isset($errors['status'])): ?>
                                    <div class="invalid-feedback"><?= $errors['status'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kelas_filter" class="form-label">Filter Kelas</label>
                                <select class="form-select" id="kelas_filter">
                                    <option value="">Semua Kelas</option>
                                    <?php foreach ($kelas as $k): ?>
                                        <option value="<?= $k['id'] ?>"><?= $k['nama_kelas'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="siswa_id" class="form-label">Siswa <span class="text-danger">*</span></label>
                                <select class="form-select <?= isset($errors['siswa_id']) ? 'is-invalid' : '' ?>" 
                                        id="siswa_id" name="siswa_id" required>
                                    <option value="">Pilih Siswa</option>
                                    <?php foreach ($siswa as $s): ?>
                                        <option value="<?= $s['id'] ?>" data-kelas="<?= $s['kelas_id'] ?>" 
                                                <?= old('siswa_id') == $s['id'] ? 'selected' : '' ?>>
                                            <?= $s['nis'] ?> - <?= $s['nama'] ?> (<?= $s['nama_kelas'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($errors['siswa_id'])): ?>
                                    <div class="invalid-feedback"><?= $errors['siswa_id'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control <?= isset($errors['keterangan']) ? 'is-invalid' : '' ?>" 
                                  id="keterangan" name="keterangan" rows="3" 
                                  placeholder="Masukkan keterangan tambahan (opsional)"><?= old('keterangan') ?></textarea>
                        <?php if (isset($errors['keterangan'])): ?>
                            <div class="invalid-feedback"><?= $errors['keterangan'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= base_url('/absensi') ?>" class="btn btn-secondary me-md-2">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const kelasFilter = document.getElementById('kelas_filter');
    const siswaSelect = document.getElementById('siswa_id');
    const siswaOptions = Array.from(siswaSelect.options);

    kelasFilter.addEventListener('change', function() {
        const selectedKelas = this.value;
        
        // Clear siswa select
        siswaSelect.innerHTML = '<option value="">Pilih Siswa</option>';
        
        // Filter and add options
        siswaOptions.forEach(option => {
            if (option.value && (selectedKelas === '' || option.dataset.kelas === selectedKelas)) {
                siswaSelect.appendChild(option.cloneNode(true));
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
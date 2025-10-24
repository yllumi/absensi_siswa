<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-plus-square"></i> <?= $title ?></h2>
            <a href="<?= base_url('/absensi') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Filter Form -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('/absensi/bulk-create') ?>">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" 
                                   value="<?= $tanggal ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                            <select class="form-select" id="kelas_id" name="kelas_id" required>
                                <option value="">Pilih Kelas</option>
                                <?php foreach ($kelas as $k): ?>
                                    <option value="<?= $k['id'] ?>" <?= $selectedKelas == $k['id'] ? 'selected' : '' ?>>
                                        <?= $k['nama_kelas'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i> Tampilkan Siswa
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Bulk Attendance Form -->
        <?php if (!empty($siswa)): ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Absensi Massal - <?= date('d/m/Y', strtotime($tanggal)) ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= base_url('/absensi/bulk-store') ?>">
                        <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
                        
                        <div class="mb-3">
                            <div class="row">
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="setAllStatus('hadir')">
                                        <i class="bi bi-check-all"></i> Semua Hadir
                                    </button>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="setAllStatus('tidak_hadir')">
                                        <i class="bi bi-x-circle"></i> Semua Tidak Hadir
                                    </button>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-outline-warning btn-sm" onclick="setAllStatus('izin')">
                                        <i class="bi bi-exclamation-triangle"></i> Semua Izin
                                    </button>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="setAllStatus('sakit')">
                                        <i class="bi bi-heart-pulse"></i> Semua Sakit
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="15%">NIS</th>
                                        <th width="30%">Nama Siswa</th>
                                        <th width="20%">Status</th>
                                        <th width="30%">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($siswa as $index => $s): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= $s['nis'] ?></td>
                                            <td><?= $s['nama'] ?></td>
                                            <td>
                                                <select class="form-select form-select-sm" 
                                                        name="absensi[<?= $s['id'] ?>][status]">
                                                    <option value="">Pilih Status</option>
                                                    <option value="hadir">Hadir</option>
                                                    <option value="tidak_hadir">Tidak Hadir</option>
                                                    <option value="izin">Izin</option>
                                                    <option value="sakit">Sakit</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="absensi[<?= $s['id'] ?>][keterangan]" 
                                                       placeholder="Keterangan (opsional)">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                            <a href="<?= base_url('/absensi') ?>" class="btn btn-secondary me-md-2">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Semua
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php elseif ($selectedKelas): ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-people display-1 text-muted"></i>
                    <h4 class="text-muted mt-3">Tidak ada siswa di kelas ini</h4>
                    <p class="text-muted">Silakan pilih kelas yang lain atau tambah siswa terlebih dahulu</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function setAllStatus(status) {
    const statusSelects = document.querySelectorAll('select[name*="[status]"]');
    statusSelects.forEach(select => {
        select.value = status;
    });
}
</script>
<?= $this->endSection() ?>
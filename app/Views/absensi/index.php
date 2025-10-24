<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-list-check"></i> <?= $title ?></h2>
            <div>
                <a href="<?= base_url('/absensi/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Absensi
                </a>
                <a href="<?= base_url('/absensi/bulk-create') ?>" class="btn btn-success">
                    <i class="bi bi-plus-square"></i> Absensi Massal
                </a>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('/absensi') ?>">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" 
                                   value="<?= $selectedTanggal ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="kelas_id" class="form-label">Kelas</label>
                            <select class="form-select" id="kelas_id" name="kelas_id">
                                <option value="">Semua Kelas</option>
                                <?php foreach ($kelas as $k): ?>
                                    <option value="<?= $k['id'] ?>" <?= $selectedKelas == $k['id'] ? 'selected' : '' ?>>
                                        <?= $k['nama_kelas'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid gap-2 d-md-flex">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="bi bi-search"></i> Filter
                                </button>
                                <a href="<?= base_url('/absensi') ?>" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i> Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card">
            <div class="card-body">
                <?php if (empty($absensi)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <h4 class="text-muted mt-3">Tidak ada data absensi</h4>
                        <p class="text-muted">Silakan tambah data absensi atau ubah filter pencarian</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($absensi as $index => $item): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                                        <td><?= $item['nis'] ?></td>
                                        <td><?= $item['nama'] ?></td>
                                        <td>
                                            <span class="badge bg-info"><?= $item['nama_kelas'] ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $statusClass = [
                                                'hadir' => 'success',
                                                'tidak_hadir' => 'danger', 
                                                'izin' => 'warning',
                                                'sakit' => 'info'
                                            ];
                                            $statusText = [
                                                'hadir' => 'Hadir',
                                                'tidak_hadir' => 'Tidak Hadir',
                                                'izin' => 'Izin', 
                                                'sakit' => 'Sakit'
                                            ];
                                            ?>
                                            <span class="badge bg-<?= $statusClass[$item['status']] ?>">
                                                <?= $statusText[$item['status']] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= $item['keterangan'] ? htmlspecialchars($item['keterangan']) : '-' ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= base_url('/absensi/' . $item['id']) ?>" 
                                                   class="btn btn-outline-info" title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="<?= base_url('/absensi/' . $item['id'] . '/edit') ?>" 
                                                   class="btn btn-outline-warning" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-danger" 
                                                        title="Hapus" onclick="confirmDelete(<?= $item['id'] ?>)">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus data absensi ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function confirmDelete(id) {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    const form = document.getElementById('deleteForm');
    form.action = '<?= base_url('/absensi/') ?>' + id + '/delete';
    modal.show();
}
</script>
<?= $this->endSection() ?>
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-eye"></i> <?= $title ?></h2>
            <div>
                <a href="<?= base_url('/absensi/' . $absensi['id'] . '/edit') ?>" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="<?= base_url('/absensi') ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="card-title mb-3">Informasi Siswa</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>NIS</strong></td>
                                <td><?= $absensi['nis'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>Nama</strong></td>
                                <td><?= $absensi['nama'] ?></td>
                            </tr>
                            <tr>
                                <td><strong>Kelas</strong></td>
                                <td>
                                    <span class="badge bg-info fs-6"><?= $absensi['nama_kelas'] ?></span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5 class="card-title mb-3">Informasi Absensi</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>Tanggal</strong></td>
                                <td><?= date('d/m/Y', strtotime($absensi['tanggal'])) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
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
                                    <span class="badge bg-<?= $statusClass[$absensi['status']] ?> fs-6">
                                        <?= $statusText[$absensi['status']] ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Keterangan</strong></td>
                                <td>
                                    <?php if ($absensi['keterangan']): ?>
                                        <div class="bg-light p-2 rounded">
                                            <?= nl2br(htmlspecialchars($absensi['keterangan'])) ?>
                                        </div>
                                    <?php else: ?>
                                        <em class="text-muted">Tidak ada keterangan</em>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <h5 class="card-title mb-3">Informasi Sistem</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="20%"><strong>Dibuat pada</strong></td>
                                <td><?= isset($absensi['created_at']) ? date('d/m/Y H:i:s', strtotime($absensi['created_at'])) : '-' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Diupdate pada</strong></td>
                                <td><?= isset($absensi['updated_at']) ? date('d/m/Y H:i:s', strtotime($absensi['updated_at'])) : '-' ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
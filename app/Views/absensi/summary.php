<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-bar-chart"></i> <?= $title ?></h2>
            <a href="<?= base_url('/absensi') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Filter Form -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('/absensi/summary') ?>">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="start_date" class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                   value="<?= $startDate ?>">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date" class="form-label">Tanggal Akhir</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                   value="<?= $endDate ?>">
                        </div>
                        <div class="col-md-3">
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
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i> Tampilkan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary Cards -->
        <?php if (!empty($summary)): ?>
            <?php
            $totalSiswa = count($summary);
            $totalAbsensi = array_sum(array_column($summary, 'total_absensi'));
            $totalHadir = array_sum(array_column($summary, 'hadir'));
            $totalTidakHadir = array_sum(array_column($summary, 'tidak_hadir'));
            $totalIzin = array_sum(array_column($summary, 'izin'));
            $totalSakit = array_sum(array_column($summary, 'sakit'));
            $persentaseKehadiran = $totalAbsensi > 0 ? round(($totalHadir / $totalAbsensi) * 100, 2) : 0;
            ?>
            
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><?= $totalSiswa ?></h5>
                            <p class="card-text">Total Siswa</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title text-success"><?= $totalHadir ?></h5>
                            <p class="card-text">Hadir</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title text-danger"><?= $totalTidakHadir ?></h5>
                            <p class="card-text">Tidak Hadir</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title text-warning"><?= $totalIzin ?></h5>
                            <p class="card-text">Izin</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title text-info"><?= $totalSakit ?></h5>
                            <p class="card-text">Sakit</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><?= $persentaseKehadiran ?>%</h5>
                            <p class="card-text">Kehadiran</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detail Laporan Absensi</h5>
                    <small class="text-muted">
                        Periode: <?= date('d/m/Y', strtotime($startDate)) ?> - <?= date('d/m/Y', strtotime($endDate)) ?>
                    </small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th class="text-center">Total</th>
                                    <th class="text-center">Hadir</th>
                                    <th class="text-center">Tidak Hadir</th>
                                    <th class="text-center">Izin</th>
                                    <th class="text-center">Sakit</th>
                                    <th class="text-center">% Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($summary as $index => $item): ?>
                                    <?php $persentase = $item['total_absensi'] > 0 ? round(($item['hadir'] / $item['total_absensi']) * 100, 1) : 0; ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= $item['nis'] ?></td>
                                        <td><?= $item['nama'] ?></td>
                                        <td>
                                            <span class="badge bg-info"><?= $item['nama_kelas'] ?></span>
                                        </td>
                                        <td class="text-center"><?= $item['total_absensi'] ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-success"><?= $item['hadir'] ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-danger"><?= $item['tidak_hadir'] ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-warning"><?= $item['izin'] ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info"><?= $item['sakit'] ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-<?= $persentase >= 80 ? 'success' : ($persentase >= 60 ? 'warning' : 'danger') ?>">
                                                <?= $persentase ?>%
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-bar-chart display-1 text-muted"></i>
                    <h4 class="text-muted mt-3">Tidak ada data laporan</h4>
                    <p class="text-muted">Silakan ubah filter atau tambah data absensi terlebih dahulu</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
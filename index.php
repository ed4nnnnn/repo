<?php
session_start();
include 'koneksi.php';

// safe checks (koneksi.php may die on failure; if it succeeded, $koneksi exists)
$mysql_ok = (isset($koneksi) && @mysqli_ping($koneksi));

$user_count = 0;
$aktivitas_count = 0;
if($mysql_ok){
    $r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM t_user"));
    $user_count = $r ? (int)$r['c'] : 0;
    $r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM t_aktivitas"));
    $aktivitas_count = $r ? (int)$r['c'] : 0;
}

$php_ver = phpversion();
?>
<?php include __DIR__.'/partials/header.php'; ?>

<div class="card-custom">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h3 class="mb-0">Halaman Utama</h3>
            <small class="text-muted">Untuk pengecekan cepat status aplikasi</small>
        </div>
        <div>
            <?php if(isset($_SESSION['user_id'])): ?>
                <span class="badge bg-success">Login sebagai <?= htmlspecialchars($_SESSION['nama']) ?> (<?= htmlspecialchars($_SESSION['role'] ?? '') ?>)</span>
            <?php else: ?>
                <a class="btn btn-primary" href="login.php">Login</a>
                <a class="btn btn-outline-primary" href="registrasi.php">Daftar</a>
            <?php endif; ?>
        </div>
    </div>

    <hr>

    <div class="row">
        <div class="col-md-4">
            <div class="card p-3 mb-3">
                <h5>Status Server</h5>
                <p class="mb-1"><strong>PHP:</strong> <?= htmlspecialchars($php_ver) ?></p>
                <p class="mb-0"><strong>MySQL:</strong>
                    <?php if($mysql_ok): ?>
                        <span class="text-success">Terhubung</span>
                    <?php else: ?>
                        <span class="text-danger">Tidak terhubung</span>
                    <?php endif; ?>
                </p>
            </div>

            <div class="card p-3">
                <h5>Quick Links</h5>
                <ul class="list-unstyled mb-0">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="karyawan.php">Dashboard Karyawan</a></li>
                    <li><a href="admin.php">Dashboard Admin</a></li>
                    <li><a href="manager.php">Dashboard Manager</a></li>
                    <li><a href="laporan.php">Laporan</a></li>
                    <li><a href="export_exel.php">Export Excel</a></li>
                </ul>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-3 mb-3">
                <h5>Ringkasan Sistem</h5>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="p-3 border rounded">
                            <div class="text-muted small">Total Users</div>
                            <div class="fs-4 fw-bold"><?= $user_count ?></div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 border rounded">
                            <div class="text-muted small">Total Aktivitas</div>
                            <div class="fs-4 fw-bold"><?= $aktivitas_count ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-3">
                <h5>Pemeriksaan Cepat</h5>
                <p class="mb-1">Gunakan tombol di bawah untuk membuka halaman penting dan memeriksa fungsionalitas.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <a class="btn btn-outline-primary" href="login.php">Cek Login</a>
                    <a class="btn btn-outline-primary" href="registrasi.php">Cek Registrasi</a>
                    <a class="btn btn-outline-primary" href="aktivitasadd.php">Tambah Aktivitas</a>
                    <a class="btn btn-outline-secondary" href="aktivitas.php">List Aktivitas</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__.'/partials/footer.php'; ?>
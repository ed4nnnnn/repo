<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
include 'koneksi.php';

$user_count = 0;
$aktivitas_count = 0;
if(isset($koneksi) && @mysqli_ping($koneksi)){
    $r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM t_user"));
    $user_count = $r ? (int)$r['c'] : 0;
    $r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM t_aktivitas"));
    $aktivitas_count = $r ? (int)$r['c'] : 0;
}
?>
<?php include __DIR__.'/partials/header.php'; ?>

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h3>
            <p class="text-muted mb-0">Pilih aksi cepat di bawah.</p>
        </div>
        <div>
            <a class="btn btn-outline-secondary" href="logout.php">Logout</a>
        </div>
    </div>

    <hr>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="p-3 border rounded">
                <div class="text-muted small">Total Users</div>
                <div class="fs-4 fw-bold"><?= $user_count ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded">
                <div class="text-muted small">Total Aktivitas</div>
                <div class="fs-4 fw-bold"><?= $aktivitas_count ?></div>
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            <div>
                <a class="btn btn-primary me-2" href="aktivitasadd.php">Tambah Aktivitas</a>
                <a class="btn btn-secondary" href="laporan.php">Laporan</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__.'/partials/footer.php'; ?>
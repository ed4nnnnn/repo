<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){ header("Location: login.php"); exit; }
$uid = $_SESSION['user_id'];
$nama = $_SESSION['nama'];
$user = mysqli_query($koneksi, "SELECT * FROM t_user ORDER BY dibuat_pada DESC");
$aktivitas = mysqli_query($koneksi, "SELECT a.*, u.nama AS user_nama, u.divisi FROM t_aktivitas a JOIN t_user u ON a.user_id=u.id ORDER BY a.tanggal DESC LIMIT 200");

$selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as cnt FROM t_aktivitas WHERE LOWER(status)='selesai'"))['cnt'];
$proses  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as cnt FROM t_aktivitas WHERE LOWER(status)='proses'"))['cnt'];
?>
<?php include __DIR__.'/partials/header.php'; ?>

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Dashboard Admin — <?= htmlspecialchars($nama) ?></h3>
        <div>
            <a class="btn btn-sm btn-outline-secondary" href="registrasi.php">Buat User</a>
            <a class="btn btn-sm btn-outline-secondary" href="laporan.php">Laporan</a>
        </div>
    </div>

    <h5>Daftar User</h5>
    <table class="table table-striped table-custom mb-4">
        <thead>
            <tr><th>#</th><th>Nama</th><th>Jabatan</th><th>Divisi</th><th>Role</th></tr>
        </thead>
        <tbody>
        <?php $i=1; while($u = mysqli_fetch_assoc($user)): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($u['nama']) ?></td>
            <td><?= htmlspecialchars($u['jabatan']) ?></td>
            <td><?= htmlspecialchars($u['divisi']) ?></td>
            <td><?= htmlspecialchars($u['role']) ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <h5>Aktivitas Terbaru</h5>
    <table class="table table-striped table-custom mb-4">
        <thead>
            <tr><th>#</th><th>Nama</th><th>Divisi</th><th>Tanggal</th><th>Deskripsi</th><th>Status</th></tr>
        </thead>
        <tbody>
        <?php $j=1; while($a = mysqli_fetch_assoc($aktivitas)): ?>
        <tr>
            <td><?= $j++ ?></td>
            <td><?= htmlspecialchars($a['user_nama']) ?></td>
            <td><?= htmlspecialchars($a['divisi']) ?></td>
            <td><?= htmlspecialchars($a['tanggal']) ?></td>
            <td><?= htmlspecialchars($a['deskripsi']) ?></td>
            <td><?= htmlspecialchars($a['status']) ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <h5>Ringkasan</h5>
    <div class="mb-3">
        <canvas id="chartAdmin" width="400" height="200"></canvas>
    </div>

    <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>

<?php include __DIR__.'/partials/footer.php'; ?>

<script>
const ctx = document.getElementById('chartAdmin');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Selesai','Proses'],
        datasets: [{ data: [<?= (int)$selesai ?>, <?= (int)$proses ?>], backgroundColor:['#4CAF50','#FFC107'] }]
    }
});
</script>
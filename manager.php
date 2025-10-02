<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'manager'){ header("Location: login.php"); exit; }
$uid = $_SESSION['user_id'];
$nama = $_SESSION['nama'];
$total_selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as cnt FROM t_aktivitas WHERE LOWER(status)='selesai'"))['cnt'];
$total_proses   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as cnt FROM t_aktivitas WHERE LOWER(status)='proses'"))['cnt'];

$labels = []; $dataVals = [];
$q = mysqli_query($koneksi, "SELECT u.divisi, COUNT(*) as total FROM t_aktivitas a JOIN t_user u ON a.user_id=u.id GROUP BY u.divisi");
while($r = mysqli_fetch_assoc($q)){
    $labels[] = $r['divisi'] ?: 'Lainnya';
    $dataVals[] = (int)$r['total'];
}

$recent = mysqli_query($koneksi, "SELECT a.*, u.nama, u.divisi FROM t_aktivitas a JOIN t_user u ON a.user_id=u.id ORDER BY a.tanggal DESC LIMIT 15");
?>
<?php include __DIR__.'/partials/header.php'; ?>

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Dashboard Manager — <?= htmlspecialchars($nama) ?></h3>
        <div>
            <a class="btn btn-sm btn-secondary" href="laporan.php">Laporan</a>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <div class="p-3 border rounded">
                <div class="text-muted small">Aktivitas Selesai</div>
                <div class="fs-4 fw-bold"><?= (int)$total_selesai ?></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-3 border rounded">
                <div class="text-muted small">Aktivitas Proses</div>
                <div class="fs-4 fw-bold"><?= (int)$total_proses ?></div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <canvas id="chartStatus" width="400" height="200"></canvas>
    </div>

    <div class="mb-4">
        <canvas id="chartDivisi" width="600" height="300"></canvas>
    </div>

    <h5>Aktivitas Terbaru</h5>
    <table class="table table-striped table-custom">
        <thead><tr><th>Tanggal</th><th>Nama</th><th>Divisi</th><th>Deskripsi</th><th>Status</th></tr></thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($recent)): ?>
        <tr>
            <td><?= htmlspecialchars($row['tanggal']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['divisi']) ?></td>
            <td><?= htmlspecialchars($row['deskripsi']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>

<?php include __DIR__.'/partials/footer.php'; ?>

<script>
new Chart(document.getElementById('chartStatus'), {
    type: 'pie',
    data: { labels: ['Selesai','Proses'], datasets: [{ data: [<?= (int)$total_selesai ?>, <?= (int)$total_proses ?>] }] }
});
new Chart(document.getElementById('chartDivisi'), {
    type: 'bar',
    data: { labels: <?= json_encode($labels) ?>, datasets: [{ label: 'Aktivitas per Divisi', data: <?= json_encode($dataVals) ?> }] },
    options: { scales: { y: { beginAtZero: true } } }
});
</script>
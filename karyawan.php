<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'karyawan'){
    header("Location: login.php");
    exit;
}
$uid = $_SESSION['user_id'];
$nama = $_SESSION['nama'];

$data = mysqli_query($koneksi, "SELECT * FROM t_aktivitas WHERE user_id=".$uid." ORDER BY tanggal DESC, jam_mulai DESC");
?>
<?php include __DIR__.'/partials/header.php'; ?>

<div class="card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Dashboard Karyawan — <?= htmlspecialchars($nama) ?></h3>
        <div>
            <a class="btn btn-sm btn-primary" href="aktivitasadd.php">Tambah Aktivitas</a>
            <a class="btn btn-sm btn-secondary" href="laporan.php">Laporan</a>
        </div>
    </div>

    <h5>Riwayat Aktivitas</h5>
    <table class="table table-striped table-custom">
        <thead>
            <tr><th>#</th><th>Tanggal</th><th>Jam</th><th>Deskripsi</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php $i=1; while($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['tanggal']) ?></td>
            <td><?= htmlspecialchars($row['jam_mulai']).' - '.htmlspecialchars($row['jam_selesai']) ?></td>
            <td>
                <?= nl2br(htmlspecialchars($row['deskripsi'])) ?>
                <?php if($row['lampiran']): ?>
                    <br><small>Lampiran: <a href="<?= htmlspecialchars($row['lampiran']) ?>" target="_blank">lihat</a></small>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td>
                <a class="btn btn-sm btn-outline-primary" href="aktivitasedit.php?id=<?= $row['aktivitas_id'] ?>">Edit</a>
                <a class="btn btn-sm btn-outline-danger" href="aktivitasdelete.php?id=<?= $row['aktivitas_id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>

<?php include __DIR__.'/partials/footer.php'; ?>
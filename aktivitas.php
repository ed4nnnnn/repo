<?php
session_start();
include 'koneksi.php';

// minimal access control
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// ambil daftar aktivitas, jika user bukan admin, tampilkan hanya milik user
$role = $_SESSION['role'] ?? 'karyawan';
$user_id = $_SESSION['user_id'];

if ($role === 'admin') {
    $sql = "SELECT a.aktivitas_id, a.tanggal, a.jam_mulai, a.jam_selesai, a.deskripsi, a.status, a.lampiran, u.nama as user_nama, u.divisi
            FROM t_aktivitas a
            LEFT JOIN t_user u ON a.user_id = u.id
            ORDER BY a.tanggal DESC";
} else {
    $sql = "SELECT a.aktivitas_id, a.tanggal, a.jam_mulai, a.jam_selesai, a.deskripsi, a.status, a.lampiran, u.nama as user_nama, u.divisi
            FROM t_aktivitas a
            LEFT JOIN t_user u ON a.user_id = u.id
            WHERE a.user_id = " . (int)$user_id . "
            ORDER BY a.tanggal DESC";
}

$res = mysqli_query($conn, $sql);

include 'partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Daftar Aktivitas</h3>
    <a href="aktivitasadd.php" class="btn btn-primary">Tambah Aktivitas</a>
</div>

<?php if ($res === false): ?>
    <div class="alert alert-danger">Query error: <?php echo htmlspecialchars(mysqli_error($conn)); ?></div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Deskripsi</th>
                    <th>User</th>
                    <th>Divisi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($row = mysqli_fetch_assoc($res)): ?>
                    <tr onclick="location.href='aktivitasedit.php?id=' + <?php echo (int)$row['aktivitas_id']; ?>" style="cursor:pointer">
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
                        <td><?php echo htmlspecialchars((($row['jam_mulai'] ?? '') . ' - ' . ($row['jam_selesai'] ?? ''))); ?></td>
                        <td><?php echo htmlspecialchars($row['deskripsi']); ?><?php if(!empty($row['lampiran'])) echo "<br><small>Lampiran: <a href='".htmlspecialchars($row['lampiran'])."' target='_blank'>lihat</a></small>"; ?></td>
                        <td><?php echo htmlspecialchars($row['user_nama']); ?></td>
                        <td><?php echo htmlspecialchars($row['divisi']); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                        <td><a href="aktivitasedit.php?id=<?php echo (int)$row['aktivitas_id']; ?>">Edit</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'partials/footer.php'; ?>

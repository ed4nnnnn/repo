<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }

$msg = "";
if(isset($_POST['simpan'])){
    $jenis = $_POST['jenis_laporan'];
    $awal = $_POST['periode_awal'];
    $akhir = $_POST['periode_akhir'];
    $ringkasan = $_POST['ringkasan'];

    $sql = "INSERT INTO t_laporan (jenis_laporan, periode_awal, periode_akhir, ringkasan) VALUES (
        '".mysqli_real_escape_string($koneksi,$jenis)."',
        '".mysqli_real_escape_string($koneksi,$awal)."',
        '".mysqli_real_escape_string($koneksi,$akhir)."',
        '".mysqli_real_escape_string($koneksi,$ringkasan)."'
    )";
    if(mysqli_query($koneksi,$sql)){
        $msg = "Laporan tersimpan.";
    } else {
        $msg = "Gagal: ".mysqli_error($koneksi);
    }
}

$list = mysqli_query($koneksi, "SELECT * FROM t_laporan ORDER BY dibuat_pada DESC");
?>
<?php include __DIR__.'/partials/header.php'; ?>

<div class="card-custom">
    <h3 class="mb-3">Kelola Laporan</h3>
    <?php if($msg) echo "<div class='alert alert-success'>".htmlspecialchars($msg)."</div>"; ?>
    <form method="post" class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Jenis Laporan</label>
            <select class="form-select" name="jenis_laporan" required>
                <option value="Harian">Harian</option>
                <option value="Mingguan">Mingguan</option>
                <option value="Bulanan">Bulanan</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Periode Awal</label>
            <input class="form-control" type="date" name="periode_awal" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Periode Akhir</label>
            <input class="form-control" type="date" name="periode_akhir" required>
        </div>
        <div class="col-12">
            <label class="form-label">Ringkasan</label>
            <textarea class="form-control" name="ringkasan" rows="3"></textarea>
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit" name="simpan">Simpan Laporan</button>
        </div>
    </form>
</div>

<div class="card-custom">
    <h4>Arsip Laporan</h4>
    <table class="table table-striped table-custom mt-3">
        <thead>
            <tr><th>ID</th><th>Jenis</th><th>Periode</th><th>Ringkasan</th><th>Dibuat Pada</th></tr>
        </thead>
        <tbody>
        <?php while($r = mysqli_fetch_assoc($list)): ?>
            <tr>
                <td><?= $r['laporan_id'] ?></td>
                <td><?= htmlspecialchars($r['jenis_laporan']) ?></td>
                <td><?= htmlspecialchars($r['periode_awal'].' s/d '.$r['periode_akhir']) ?></td>
                <td><?= htmlspecialchars($r['ringkasan']) ?></td>
                <td><?= $r['dibuat_pada'] ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <p><a class="btn btn-secondary btn-sm" href="<?= ($_SESSION['role']=='admin')?'admin.php':(($_SESSION['role']=='manager')?'manager.php':'karyawan.php') ?>">Kembali</a></p>
</div>

<?php include __DIR__.'/partials/footer.php'; ?>
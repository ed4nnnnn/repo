<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }

$id = intval($_GET['id'] ?? 0);
$res = mysqli_query($koneksi, "SELECT * FROM t_aktivitas WHERE aktivitas_id=".$id." LIMIT 1");
$row = mysqli_fetch_assoc($res);
if(!$row){ die("Data tidak ditemukan."); }

if($row['user_id'] != $_SESSION['user_id'] && $_SESSION['role'] != 'admin'){
    die("Tidak punya akses.");
}

$msg = "";
if(isset($_POST['update'])){
    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'] ?: null;
    $jam_selesai = $_POST['jam_selesai'] ?: null;
    $deskripsi = $_POST['deskripsi'];
    $status = ucfirst(strtolower($_POST['status']));

    $lampiran_path = $row['lampiran'];
    if(isset($_FILES['lampiran']) && $_FILES['lampiran']['error'] == UPLOAD_ERR_OK){
        if(!is_dir(__DIR__.'/uploads')) @mkdir(__DIR__.'/uploads',0755,true);
        $fname = basename($_FILES['lampiran']['name']);
        $ext = pathinfo($fname, PATHINFO_EXTENSION);
        $newname = 'lampiran'.time().'_'.rand(100,999).'.'.$ext;
        $target = __DIR__.'/uploads/'.$newname;
        if(move_uploaded_file($_FILES['lampiran']['tmp_name'], $target)){
            if($row['lampiran'] && file_exists(__DIR__ . '/' . $row['lampiran'])) @unlink(__DIR__ . '/' . $row['lampiran']);
            $lampiran_path = 'uploads/'.$newname;
        }
    }

    $sql = "UPDATE t_aktivitas SET tanggal='".mysqli_real_escape_string($koneksi,$tanggal)."', jam_mulai='".mysqli_real_escape_string($koneksi,$jam_mulai)."', jam_selesai='".mysqli_real_escape_string($koneksi,$jam_selesai)."', deskripsi='".mysqli_real_escape_string($koneksi,$deskripsi)."', status='".mysqli_real_escape_string($koneksi,$status)."', lampiran='".mysqli_real_escape_string($koneksi,$lampiran_path)."' WHERE aktivitas_id=".$id;
    if(mysqli_query($koneksi, $sql)){
        header("Location: karyawan.php");
        exit;
    } else {
        $msg = "Gagal update: ".mysqli_error($koneksi);
    }
}
?>
<?php include __DIR__.'/partials/header.php'; ?>

<div class="card-custom">
    <h3 class="mb-3">Edit Aktivitas</h3>
    <?php if($msg) echo "<div class='alert alert-danger'>".htmlspecialchars($msg)."</div>"; ?>
    <form method="post" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Tanggal</label>
            <input class="form-control" type="date" name="tanggal" value="<?= htmlspecialchars($row['tanggal']) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Jam Mulai</label>
            <input class="form-control" type="time" name="jam_mulai" value="<?= htmlspecialchars($row['jam_mulai']) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Jam Selesai</label>
            <input class="form-control" type="time" name="jam_selesai" value="<?= htmlspecialchars($row['jam_selesai']) ?>">
        </div>
        <div class="col-12">
            <label class="form-label">Deskripsi</label>
            <textarea class="form-control" name="deskripsi" rows="5" required><?= htmlspecialchars($row['deskripsi']) ?></textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
                <option value="proses" <?= strtolower($row['status'])=='proses' ? 'selected' : '' ?>>Proses</option>
                <option value="selesai" <?= strtolower($row['status'])=='selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>
        </div>
        <div class="col-md-8">
            <label class="form-label">Lampiran (opsional)</label>
            <input class="form-control" type="file" name="lampiran">
            <?php if($row['lampiran']): ?>
                <small class="d-block mt-2">Lampiran sekarang: <a href="<?= htmlspecialchars($row['lampiran']) ?>" target="_blank">lihat</a></small>
            <?php endif; ?>
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit" name="update">Update</button>
            <a class="btn btn-secondary" href="karyawan.php">Batal</a>
        </div>
    </form>
</div>

<?php include __DIR__.'/partials/footer.php'; ?>
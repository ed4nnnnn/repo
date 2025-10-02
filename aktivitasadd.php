<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }

$msg = "";
if(isset($_POST['simpan'])){
    $user_id = $_SESSION['user_id'];
    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'] ?: null;
    $jam_selesai = $_POST['jam_selesai'] ?: null;
    $deskripsi = $_POST['deskripsi'];
    $status = ucfirst(strtolower($_POST['status']));

    $lampiran_path = null;
    if(isset($_FILES['lampiran']) && $_FILES['lampiran']['error'] == UPLOAD_ERR_OK){
        if(!is_dir(__DIR__.'/uploads')) @mkdir(__DIR__.'/uploads',0755,true);
        $fname = basename($_FILES['lampiran']['name']);
        $ext = pathinfo($fname, PATHINFO_EXTENSION);
        $newname = 'lamp_'.time().'_'.rand(100,999).'.'.$ext;
        $target = __DIR__. '/uploads/' . $newname;
        if(move_uploaded_file($_FILES['lampiran']['tmp_name'], $target)){
            $lampiran_path = 'uploads/'.$newname;
        }
    }

    $sql = "INSERT INTO t_aktivitas (user_id,tanggal,jam_mulai,jam_selesai,deskripsi,status,lampiran)
            VALUES ('".$user_id."','".mysqli_real_escape_string($koneksi,$tanggal)."','".mysqli_real_escape_string($koneksi,$jam_mulai)."','".mysqli_real_escape_string($koneksi,$jam_selesai)."','".mysqli_real_escape_string($koneksi,$deskripsi)."','".mysqli_real_escape_string($koneksi,$status)."','".mysqli_real_escape_string($koneksi,$lampiran_path)."')";
    if(mysqli_query($koneksi, $sql)){
        header("Location: karyawan.php");
        exit;
    } else {
        $msg = "Gagal: ".mysqli_error($koneksi);
    }
}
?>
<?php include __DIR__.'/partials/header.php'; ?>

<div class="card-custom">
    <h3 class="mb-3">Tambah Aktivitas</h3>
    <?php if($msg) echo "<div class='alert alert-danger'>".htmlspecialchars($msg)."</div>"; ?>
    <form method="post" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Tanggal</label>
            <input class="form-control" type="date" name="tanggal" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Jam Mulai</label>
            <input class="form-control" type="time" name="jam_mulai">
        </div>
        <div class="col-md-4">
            <label class="form-label">Jam Selesai</label>
            <input class="form-control" type="time" name="jam_selesai">
        </div>
        <div class="col-12">
            <label class="form-label">Deskripsi</label>
            <textarea class="form-control" name="deskripsi" rows="5" required></textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
                <option value="proses">Proses</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>
        <div class="col-md-8">
            <label class="form-label">Lampiran</label>
            <input class="form-control" type="file" name="lampiran">
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit" name="simpan">Simpan</button>
            <a class="btn btn-secondary" href="karyawan.php">Batal</a>
        </div>
    </form>
</div>

<?php include __DIR__.'/partials/footer.php'; ?>
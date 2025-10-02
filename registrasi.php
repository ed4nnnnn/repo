<?php
include 'koneksi.php';
session_start();

$msg = "";
if(isset($_POST['register'])){
    $nama = trim($_POST['nama']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $jabatan = trim($_POST['jabatan']);
    $divisi = trim($_POST['divisi']);
    $role = $_POST['role'] ?? 'Karyawan';

    $chk = mysqli_query($koneksi, "SELECT id FROM t_user WHERE nama='" . mysqli_real_escape_string($koneksi,$nama) . "' LIMIT 1");
    if(mysqli_num_rows($chk) > 0){
        $msg = "Nama sudah dipakai, pilih nama lain.";
    } else {
        $sql = "INSERT INTO t_user (nama,password,jabatan,divisi,role) VALUES (
            '".mysqli_real_escape_string($koneksi,$nama)."',
            '".mysqli_real_escape_string($koneksi,$password)."',
            '".mysqli_real_escape_string($koneksi,$jabatan)."',
            '".mysqli_real_escape_string($koneksi,$divisi)."',
            '".mysqli_real_escape_string($koneksi,$role)."'
        )";
        if(mysqli_query($koneksi, $sql)){
            header("Location: login.php");
            exit;
        } else {
            $msg = "Gagal register: " . mysqli_error($koneksi);
        }
    }
}
?>
<?php include __DIR__.'/partials/header.php'; ?>

<div class="card-custom">
    <h3 class="mb-3">Buat Akun Baru</h3>
    <?php if($msg): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="post" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama</label>
            <input class="form-control" type="text" name="nama" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Jabatan</label>
            <input class="form-control" type="text" name="jabatan">
        </div>
        <div class="col-md-6">
            <label class="form-label">Divisi</label>
            <input class="form-control" type="text" name="divisi">
        </div>
        <div class="col-md-6">
            <label class="form-label">Role</label>
            <select class="form-select" name="role">
                <option value="Karyawan">Karyawan</option>
                <option value="Manager">Manager</option>
                <option value="Admin">Admin</option>
            </select>
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit" name="register">Daftar</button>
            <a class="btn btn-link" href="login.php">Ke Login</a>
        </div>
    </form>
</div>

<?php include __DIR__.'/partials/footer.php'; ?>
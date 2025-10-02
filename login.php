<?php
session_start();
include 'koneksi.php';
$msg = "";

if (isset($_POST['login'])) {
    $nama = trim($_POST['nama']);
    $password = trim($_POST['password']);

    // ambil user berdasarkan nama
    $sql = "SELECT * FROM t_user WHERE nama='" . mysqli_real_escape_string($koneksi, $nama) . "' LIMIT 1";
    $result = mysqli_query($koneksi, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // verifikasi password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = strtolower($user['role']);

            if ($_SESSION['role'] == 'admin') {
                header("Location: admin.php"); exit;
            } elseif ($_SESSION['role'] == 'manager') {
                header("Location: manager.php"); exit;
            } else {
                header("Location: karyawan.php"); exit;
            }
        } else {
            $msg = "Password salah.";
        }
    } else {
        $msg = "Nama tidak ditemukan.";
    }
}
?>
<?php include __DIR__.'/partials/header.php'; ?>

<div class="card-custom">
    <h3 class="mb-3">Login</h3>
    <?php if ($msg): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="post" class="row g-3">
        <div class="col-12">
            <label class="form-label">Nama</label>
            <input class="form-control" type="text" name="nama" required>
        </div>
        <div class="col-12">
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password" required>
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit" name="login">Login</button>
            <a href="registrasi.php" class="btn btn-link">Daftar</a>
        </div>
    </form>
</div>

<?php include __DIR__.'/partials/footer.php'; ?>
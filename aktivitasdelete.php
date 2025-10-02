<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit; }

$id = intval($_GET['id'] ?? 0);
$res = mysqli_query($koneksi, "SELECT * FROM t_aktivitas WHERE aktivitas_id=".$id." LIMIT 1");
$row = mysqli_fetch_assoc($res);
if(!$row) { header("Location: karyawan.php"); exit; }

if($row['user_id'] != $_SESSION['user_id'] && $_SESSION['role'] != 'admin'){
    die("Tidak punya akses.");
}

// hapus lampiran jika ada
if($row['lampiran'] && file_exists(__DIR__ . '/' . $row['lampiran'])) @unlink(__DIR__ . '/' . $row['lampiran']);

mysqli_query($koneksi, "DELETE FROM t_aktivitas WHERE aktivitas_id=".$id);
header("Location: karyawan.php");
exit;
?>
<?php
$host = "localhost";
$user = "root";
$pass = ""; // default XAMPP password kosong

// default database name used in this project
// change this if your database has a different name
$db   = "dbdashboarddd";

// create connection in variable $conn so other files can use it
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
// backward compatibility: some files use $koneksi variable
$koneksi = $conn;
?>
<?php
include 'koneksi.php';
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_aktivitas_".date('Ymd_His').".xls");

echo "Tanggal\tNama\tDivisi\tJam Mulai\tJam Selesai\tDeskripsi\tStatus\n";
$q = mysqli_query($koneksi, "SELECT a.*, u.nama, u.divisi FROM t_aktivitas a JOIN t_user u ON a.user_id=u.id ORDER BY a.tanggal DESC");
while($r = mysqli_fetch_assoc($q)){
    echo $r['tanggal']."\t".$r['nama']."\t".$r['divisi']."\t".$r['jam_mulai']."\t".$r['jam_selesai']."\t".strip_tags($r['deskripsi'])."\t".$r['status']."\n";
}
exit;
?>
<?php
require_once "../../config/database.php";

$type = isset($_GET['type']) ? $_GET['type'] : 'pengaduan';

header("Content-type: application/vnd-ms-excel");

if($type == "siswa"){

header("Content-Disposition: attachment; filename=Data_Siswa.xls");

$query = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama_lengkap ASC");

?>

<table border="1">

<tr>
<th>No</th>
<th>NISN</th>
<th>Nama</th>
<th>Username</th>
<th>Email</th>
<th>No HP</th>
<th>Kelas</th>
<th>Jurusan</th>
</tr>

<?php
$no = 1;

while($row = mysqli_fetch_assoc($query)){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $row['nisn']; ?></td>
<td><?php echo $row['nama_lengkap']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['no_hp']; ?></td>
<td><?php echo $row['kelas']; ?></td>
<td><?php echo $row['jurusan']; ?></td>

</tr>

<?php } ?>

</table>

<?php

}else{

header("Content-Disposition: attachment; filename=Laporan_Pengaduan.xls");

$query = mysqli_query($conn, "
SELECT p.*, s.nama_lengkap 
FROM pengaduan p
JOIN siswa s ON p.nisn = s.nisn
ORDER BY p.tanggal_pengaduan DESC
");

?>

<table border="1">

<tr>
<th>No</th>
<th>Tanggal</th>
<th>NISN</th>
<th>Nama</th>
<th>Judul</th>
<th>Kategori</th>
<th>Status</th>
</tr>

<?php
$no = 1;

while($row = mysqli_fetch_assoc($query)){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $row['tanggal_pengaduan']; ?></td>
<td><?php echo $row['nisn']; ?></td>
<td><?php echo $row['nama_lengkap']; ?></td>
<td><?php echo $row['judul_pengaduan']; ?></td>
<td><?php echo $row['kategori']; ?></td>
<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</table>

<?php } ?>
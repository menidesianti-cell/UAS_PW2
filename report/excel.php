<?php
require_once "../config/Database.php";
$db = new Database();
$conn = $db->connect();
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_buku.xls");
?>
<table border="1">
<tr>
<th>No</th>
<th>ID Buku</th>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Kategori</th>
<th>Stok</th>
<th>Lokasi Rak</th>
</tr>
<?php
$no=1;
$data=$conn->query("SELECT * FROM buku");
while($row=$data->fetch_assoc()){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['id_buku'] ?></td>
<td><?= $row['judul'] ?></td>
<td><?= $row['penulis'] ?></td>
<td><?= $row['penerbit'] ?></td>
<td><?= $row['tahun_terbit'] ?></td>
<td><?= $row['kategori'] ?></td>
<td><?= $row['stok'] ?></td>
<td><?= $row['lokasi_rak'] ?></td>
</tr>
<?php } ?>
</table>
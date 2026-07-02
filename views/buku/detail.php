<?php
include "../layout/header.php";
include "../layout/sidebar.php";
require_once "../../models/Buku.php";
$buku = new Buku();
$id = $_GET['id'];
$data = $buku->getById($id);
$row = $data->fetch_assoc();
?>
<h2>Detail Buku</h2>
<hr>
<div class="card">
<div class="card-body">
<div class="row">
<div class="col-md-4">
<img
src="../../uploads/<?= $row['cover']; ?>"
class="img-fluid">
</div>
<div class="col-md-8">
<table class="table">
<tr>
<th>ID Buku</th>
<td><?= $row['id_buku'] ?></td>
</tr>
<tr>
<th>Judul</th>
<td><?= $row['judul'] ?></td>
</tr>
<tr>
<th>Penulis</th>
<td><?= $row['penulis'] ?></td>
</tr>
<tr>
<th>Penerbit</th>
<td><?= $row['penerbit'] ?></td>
</tr>
<tr>
<th>Tahun</th>
<td><?= $row['tahun_terbit'] ?></td>
</tr>
<tr>
<th>Kategori</th>
<td><?= $row['kategori'] ?></td>
</tr>
<tr>
<th>Stok</th>
<td><?= $row['stok'] ?></td>
</tr>
<tr>
<th>Lokasi Rak</th>
<td><?= $row['lokasi_rak'] ?></td>
</tr>
</table>
<a href="index.php"
class="btn btn-secondary">
Kembali
</a>
</div>
</div>
</div>
</div>
<?php include "../layout/footer.php"; ?>
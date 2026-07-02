<?php
include "../layout/header.php";
include "../layout/sidebar.php";
require_once "../../models/Buku.php";
$buku = new Buku();
$id = $_GET['id'];
$data = $buku->getById($id);
$row = $data->fetch_assoc();
?>
<h2>Edit Buku</h2>
<hr>
<form action="../../controllers/BukuController.php"
method="POST"
enctype="multipart/form-data">
<input
type="hidden"
name="cover_lama"
value="<?= $row['cover'] ?>">
<div class="mb-3">
<label>ID Buku</label>
<input
type="text"
name="id_buku"
class="form-control"
value="<?= $row['id_buku'] ?>"
readonly>
</div>
<div class="mb-3">
<label>Judul</label>
<input
type="text"
name="judul"
class="form-control"
value="<?= $row['judul'] ?>"
required>
</div>
<div class="mb-3">
<label>Penulis</label>
<input
type="text"
name="penulis"
class="form-control"
value="<?= $row['penulis'] ?>"
required>
</div>
<div class="mb-3">
<label>Penerbit</label>
<input
type="text"
name="penerbit"
class="form-control"
value="<?= $row['penerbit'] ?>"
required>
</div>
<div class="mb-3">
<label>Tahun</label>
<input
type="number"
name="tahun_terbit"
class="form-control"
value="<?= $row['tahun_terbit'] ?>"
required>
</div>
<div class="mb-3">
<label>Kategori</label>
<input
type="text"
name="kategori"
class="form-control"
value="<?= $row['kategori'] ?>"
required>
</div>
<div class="mb-3">
<label>Stok</label>
<input
type="number"
name="stok"
class="form-control"
value="<?= $row['stok'] ?>"
required>
</div>
<div class="mb-3">
<label>Lokasi Rak</label>
<input
type="text"
name="lokasi_rak"
class="form-control"
value="<?= $row['lokasi_rak'] ?>"
required>
</div>
<div class="mb-3">
<img
src="../../uploads/<?= $row['cover'] ?>"
width="120">
</div>
<div class="mb-3">
<label>Ganti Cover</label>
<input
type="file"
name="cover"
class="form-control">
</div>
<button
name="edit"
class="btn btn-primary">
Update
</button>
<a
href="index.php"
class="btn btn-secondary">
Kembali
</a>
</form>
<?php include "../layout/footer.php"; ?>
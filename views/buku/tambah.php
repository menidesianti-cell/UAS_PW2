<?php
include "../layout/header.php";
include "../layout/sidebar.php";
?>
<h2>Tambah Buku</h2>
<hr>
<form action="../../controllers/BukuController.php"
      method="POST"
      enctype="multipart/form-data">
<div class="row">
<div class="col-md-6">
<div class="mb-3">
<label>ID Buku</label>
<input type="text"
name="id_buku"
class="form-control"
required>
</div>
<div class="mb-3">
<label>Judul Buku</label>
<input type="text"
name="judul"
class="form-control"
required>
</div>
<div class="mb-3">
<label>Penulis</label>
<input type="text"
name="penulis"
class="form-control"
required>
</div>
<div class="mb-3">
<label>Penerbit</label>
<input type="text"
name="penerbit"
class="form-control"
required>
</div>
<div class="mb-3">
<label>Tahun Terbit</label>
<input type="number"
name="tahun_terbit"
min="1900"
max="<?= date('Y') ?>"
class="form-control"
required>
</div>
</div>
<div class="col-md-6">
<div class="mb-3">
<label>Kategori</label>
<select
name="kategori"
class="form-control"
required>
<option value="">-- Pilih --</option>
<option>Pemrograman</option>
<option>Database</option>
<option>Web</option>
<option>Jaringan</option>
<option>Sistem Operasi</option>
</select>
</div>
<div class="mb-3">
<label>Stok</label>
<input
type="number"
name="stok"
class="form-control"
required>
</div>
<div class="mb-3">
<label>Lokasi Rak</label>
<input
type="text"
name="lokasi_rak"
class="form-control"
required>
</div>
<div class="mb-3">
<label>Cover Buku</label>
<input
type="file"
name="cover"
class="form-control"
accept=".jpg,.jpeg,.png"
required>
</div>
<button
name="tambah"
class="btn btn-success">
Simpan
</button>
<a
href="index.php"
class="btn btn-secondary">
Kembali
</a>
</div>
</div>
</form>
<?php include "../layout/footer.php"; ?>
<?php
include "layout/header.php";
include "layout/sidebar.php";
require_once "../models/Buku.php";
$buku = new Buku();
$data = $buku->getAll();
$total = $data->num_rows;
?>
<h2>
Dashboard
</h2>
<hr>
<div class="row">
<div class="col-md-4">
<div class="card bg-primary text-white">
<div class="card-body">
<h5>Total Buku</h5>
<h2><?= $total ?></h2>
</div>
</div>
</div>
<div class="col-md-4">
<div class="card bg-success text-white">
<div class="card-body">
<h5>Login Sebagai</h5>
<h5><?= $_SESSION['nama']; ?></h5>
</div>
</div>
</div>
<div class="col-md-4">
<div class="card bg-warning">
<div class="card-body">
<h5>Project</h5>
<p>UAS Pemrograman Web 2</p>
</div>
</div>
</div>
</div>
<br>
<div class="card">
<div class="card-header">
Selamat Datang
</div>
<div class="card-body">
<p>
Selamat datang di Sistem Informasi Perpustakaan.
Gunakan menu di sebelah kiri untuk mengelola data buku.
</p>
</div>
</div>
<?php include "layout/footer.php"; ?>
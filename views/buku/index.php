<?php
include "../layout/header.php";
include "../layout/sidebar.php";
require_once "../../models/Buku.php";
$buku = new Buku();
// Pencarian
if (isset($_GET['keyword']) && $_GET['keyword'] != "") {
    $data = $buku->search($_GET['keyword']);
} else {
    $data = $buku->getAll();
}
?>
<h2>Data Buku</h2>
<hr>
<div class="d-flex justify-content-between mb-3">
    <a href="tambah.php" class="btn btn-primary">
        + Tambah Buku
    </a>
<div class="mb-3">
<a href="../../report/excel.php"
class="btn btn-success">
Export Excel
</a>
<a href="../../report/pdf.php"
class="btn btn-danger">
Export PDF
</a>
</div>
    <form method="GET" class="d-flex">
        <input
            type="text"
            name="keyword"
            class="form-control me-2"
            placeholder="Cari judul, penulis, kategori..."
            value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
        <button type="submit" class="btn btn-success me-2">
            Cari
        </button>
        <a href="index.php" class="btn btn-secondary">
            Reset
        </a>
    </form>
</div>
<table class="table table-bordered table-hover table-striped">
    <thead class="table-dark">
    <tr>
        <th>No</th>
        <th>Cover</th>
        <th>ID Buku</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Kategori</th>
        <th>Stok</th>
        <th width="200">Aksi</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $no = 1;
    if ($data->num_rows > 0) :
        while ($row = $data->fetch_assoc()) :
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td>
            <img src="../../uploads/<?= $row['cover']; ?>"
                 width="70"
                 height="90"
                 style="object-fit:cover;">
        </td>
        <td><?= $row['id_buku']; ?></td>
        <td><?= $row['judul']; ?></td>
        <td><?= $row['penulis']; ?></td>
        <td><?= $row['kategori']; ?></td>
        <td><?= $row['stok']; ?></td>
        <td>
            <a href="detail.php?id=<?= $row['id_buku']; ?>"
               class="btn btn-info btn-sm">
                Detail
            </a>
            <a href="edit.php?id=<?= $row['id_buku']; ?>"
               class="btn btn-warning btn-sm">
                Edit
            </a>
            <a href="../../controllers/BukuController.php?hapus=<?= $row['id_buku']; ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin ingin menghapus data ini?')">
                Hapus
            </a>
        </td>
    </tr>
    <?php
        endwhile;

    else:
    ?>
    <tr>
        <td colspan="8" class="text-center text-danger">
            Data tidak ditemukan.
        </td>
    </tr>
    <?php endif; ?>
    </tbody>
</table>
<?php include "../layout/footer.php"; ?>
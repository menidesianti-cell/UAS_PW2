<?php
require_once __DIR__ . "/../config/Database.php";
class Buku
{
    private $conn;
    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }
    // Menampilkan semua data
    public function getAll()
    {
        return $this->conn->query("SELECT * FROM buku ORDER BY id_buku DESC");
    }
    // Menampilkan satu data
    public function getById($id)
    {
        return $this->conn->query(
            "SELECT * FROM buku WHERE id_buku='$id'"
        );
    }
    // Menambah data
    public function insert($data)
{
$sql="INSERT INTO buku
(
id_buku,
judul,
penulis,
penerbit,
tahun_terbit,
kategori,
stok,
lokasi_rak,
cover
)

VALUES
(
'{$data['id_buku']}',
'{$data['judul']}',
'{$data['penulis']}',
'{$data['penerbit']}',
'{$data['tahun_terbit']}',
'{$data['kategori']}',
'{$data['stok']}',
'{$data['lokasi_rak']}',
'{$data['cover']}'
)";
return $this->conn->query($sql);
}
    // Update data
    public function update($data)
    {
        $sql = "UPDATE buku SET
        judul='{$data['judul']}',
        penulis='{$data['penulis']}',
        penerbit='{$data['penerbit']}',
        tahun_terbit='{$data['tahun_terbit']}',
        kategori='{$data['kategori']}',
        stok='{$data['stok']}',
        lokasi_rak='{$data['lokasi_rak']}',
        cover='{$data['cover']}'
        WHERE id_buku='{$data['id_buku']}'";
        return $this->conn->query($sql);
    }
    // Hapus data
    public function delete($id)
    {
        return $this->conn->query(
            "DELETE FROM buku WHERE id_buku='$id'"
        );
    }
    public function search($keyword)
{
    $sql = "SELECT * FROM buku
            WHERE judul LIKE '%$keyword%'
            OR penulis LIKE '%$keyword%'
            OR kategori LIKE '%$keyword%'
            ORDER BY id_buku DESC";
    return $this->conn->query($sql);
}
}
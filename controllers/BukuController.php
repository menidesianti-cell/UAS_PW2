<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../views/auth/login.php");
    exit;
}
require_once "../models/Buku.php";
$buku = new Buku();
/* =====================
   TAMBAH DATA
===================== */
if(isset($_POST['tambah'])){
$id_buku=$_POST['id_buku'];
$judul=$_POST['judul'];
$penulis=$_POST['penulis'];
$penerbit=$_POST['penerbit'];
$tahun=$_POST['tahun_terbit'];
$kategori=$_POST['kategori'];
$stok=$_POST['stok'];
$rak=$_POST['lokasi_rak'];
/* upload gambar */
$namaFile=$_FILES['cover']['name'];
$tmp=$_FILES['cover']['tmp_name'];
$ukuran=$_FILES['cover']['size'];
$ext=strtolower(pathinfo($namaFile,PATHINFO_EXTENSION));
$allowed=['jpg','jpeg','png'];
if(!in_array($ext,$allowed)){
die("Format gambar harus JPG/JPEG/PNG");
}
if($ukuran>2*1024*1024){
die("Ukuran maksimal 2MB");
}
$namaBaru=time()."_".$namaFile;
move_uploaded_file(
$tmp,
"../uploads/".$namaBaru
);
$data=[
"id_buku"=>$id_buku,
"judul"=>$judul,
"penulis"=>$penulis,
"penerbit"=>$penerbit,
"tahun_terbit"=>$tahun,
"kategori"=>$kategori,
"stok"=>$stok,
"lokasi_rak"=>$rak,
"cover"=>$namaBaru
];
$buku->insert($data);
header("Location: ../views/buku/index.php");
}
if(isset($_POST['edit'])){
$cover = $_POST['cover_lama'];
if($_FILES['cover']['name']!=""){
if(file_exists("../uploads/".$cover)){
unlink("../uploads/".$cover);
}
$cover=time()."_".$_FILES['cover']['name'];
move_uploaded_file(
$_FILES['cover']['tmp_name'],
"../uploads/".$cover);
}
$data=[
"id_buku"=>$_POST['id_buku'],
"judul"=>$_POST['judul'],
"penulis"=>$_POST['penulis'],
"penerbit"=>$_POST['penerbit'],
"tahun_terbit"=>$_POST['tahun_terbit'],
"kategori"=>$_POST['kategori'],
"stok"=>$_POST['stok'],
"lokasi_rak"=>$_POST['lokasi_rak'],
"cover"=>$cover
];
$buku->update($data);
header("Location: ../views/buku/index.php");
}
if(isset($_GET['hapus'])){
$id=$_GET['hapus'];
$data=$buku->getById($id);
$row=$data->fetch_assoc();
if(file_exists("../uploads/".$row['cover'])){
unlink("../uploads/".$row['cover']);
}
$buku->delete($id);
header("Location: ../views/buku/index.php");
}
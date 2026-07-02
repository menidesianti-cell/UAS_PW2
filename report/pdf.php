<?php
require_once "../fpdf/fpdf.php";
require_once "../config/Database.php";
$db = new Database();
$conn = $db->connect();
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,'LAPORAN DATA BUKU PERPUSTAKAAN',0,1,'C');
$pdf->Ln(5);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(10,10,'No',1);
$pdf->Cell(30,10,'ID',1);
$pdf->Cell(55,10,'Judul',1);
$pdf->Cell(40,10,'Penulis',1);
$pdf->Cell(30,10,'Kategori',1);
$pdf->Cell(20,10,'Stok',1);
$pdf->Ln();
$pdf->SetFont('Arial','',10);
$no = 1;
$data = $conn->query("SELECT * FROM buku");
while($row = $data->fetch_assoc()){
    $pdf->Cell(10,10,$no++,1);
    $pdf->Cell(30,10,$row['id_buku'],1);
    $pdf->Cell(55,10,$row['judul'],1);
    $pdf->Cell(40,10,$row['penulis'],1);
    $pdf->Cell(30,10,$row['kategori'],1);
    $pdf->Cell(20,10,$row['stok'],1);
    $pdf->Ln();}
$pdf->Output();
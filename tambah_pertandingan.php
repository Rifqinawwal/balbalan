<?php
include 'db.php';

$tanggal = $_POST['tanggal'];
$waktu = $_POST['waktu'];
$tim_a = $_POST['tim_a'];
$tim_b = $_POST['tim_b'];
$lokasi = $_POST['lokasi'];
$status = $_POST['status'];
$skor_a = isset($_POST['skor_a']) ? $_POST['skor_a'] : null;
$skor_b = isset($_POST['skor_b']) ? $_POST['skor_b'] : null;

$query = "INSERT INTO pertandingan (tanggal, waktu, tim_a, tim_b, skor_a, skor_b, lokasi, status) 
          VALUES ('$tanggal', '$waktu', '$tim_a', '$tim_b', 
                  " . ($skor_a !== null ? "'$skor_a'" : "NULL") . ", 
                  " . ($skor_b !== null ? "'$skor_b'" : "NULL") . ", 
                  '$lokasi', '$status')";

mysqli_query($koneksi, $query);

header("Location: admin.php");
exit;
?>

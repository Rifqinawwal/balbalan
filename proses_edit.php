<?php
include 'koneksi.php';

$id       = $_POST['id'];
$tanggal  = $_POST['tanggal'];
$waktu    = $_POST['waktu'];
$tim_a    = $_POST['tim_a'];
$tim_b    = $_POST['tim_b'];
$skor_a   = $_POST['skor_a'] !== '' ? $_POST['skor_a'] : null;
$skor_b   = $_POST['skor_b'] !== '' ? $_POST['skor_b'] : null;
$status   = $_POST['status'];

// Jika akan datang, kosongkan skor
if ($status === "Akan Datang") {
    $skor_a = null;
    $skor_b = null;
}

$query = "UPDATE pertandingan 
          SET tanggal='$tanggal',
              waktu='$waktu',
              tim_a='$tim_a',
              tim_b='$tim_b',
              skor_a=" . ($skor_a === null ? "NULL" : $skor_a) . ",
              skor_b=" . ($skor_b === null ? "NULL" : $skor_b) . ",
              status='$status'
          WHERE id='$id'";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php");
    exit;
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>

<?php
include 'koneksi.php';

// Ambil data form
$tim_a = $_POST['tim_a'];
$tim_b = $_POST['tim_b'];
$skor_a = $_POST['skor_a'];
$skor_b = $_POST['skor_b'];
$lokasi   = $_POST['lokasi'];
$waktu   = $_POST['waktu'];
$tanggal = $_POST['tanggal'];

// Proses upload logo tim A
$logo_tim_a = '';
if (isset($_FILES['logo_tim_a']) && $_FILES['logo_tim_a']['error'] == 0) {
    $ext = pathinfo($_FILES['logo_tim_a']['name'], PATHINFO_EXTENSION);
    $logo_tim_a = 'logo_a_' . time() . '.' . $ext;
    move_uploaded_file($_FILES['logo_tim_a']['tmp_name'], 'uploads/' . $logo_tim_a);
}

// Proses upload logo tim B
$logo_tim_b = '';
if (isset($_FILES['logo_tim_b']) && $_FILES['logo_tim_b']['error'] == 0) {
    $ext = pathinfo($_FILES['logo_tim_b']['name'], PATHINFO_EXTENSION);
    $logo_tim_b = 'logo_b_' . time() . '.' . $ext;
    move_uploaded_file($_FILES['logo_tim_b']['tmp_name'], 'uploads/' . $logo_tim_b);
}

// Simpan ke database
$sql = "INSERT INTO pertandingan (tim_a, skor_a, tim_b, skor_b, lokasi, waktu, tanggal, logo_tim_a, logo_tim_b)
        VALUES ('$tim_a', '$skor_a', '$tim_b', '$skor_b', '$lokasi', '$waktu', '$tanggal', '$logo_tim_a', '$logo_tim_b')";

if (mysqli_query($koneksi, $sql)) {
    header("Location: admin.php?status=sukses");
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}
?>

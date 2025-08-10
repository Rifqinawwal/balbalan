<?php
$koneksi = mysqli_connect("localhost", "root", "", "sepakbola");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

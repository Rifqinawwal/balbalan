<?php
include 'koneksi.php';

$id = intval($_GET['id']); // pastikan id aman

$sql = "DELETE FROM pertandingan WHERE id = $id";

if (mysqli_query($koneksi, $sql)) {
    header("Location: admin.php");
    exit; // supaya script berhenti setelah redirect
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>

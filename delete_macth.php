<?php
include 'auth.php';
include 'db.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM matches WHERE id=$id");
header("Location: admin.php");
?>

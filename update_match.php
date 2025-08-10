<?php
include 'auth.php';
include 'db.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM matches WHERE id=$id"));

if (isset($_POST['submit'])) {
    $home = $_POST['team_home'];
    $away = $_POST['team_away'];
    $sh = $_POST['score_home'];
    $sa = $_POST['score_away'];
    $date = $_POST['match_date'];

    mysqli_query($conn, "UPDATE matches SET team_home='$home', team_away='$away', score_home=$sh, score_away=$sa, match_date='$date' WHERE id=$id");
    header("Location: admin.php");
}
?>

<form method="post">
  <input name="match_date" type="date" value="<?= $data['match_date'] ?>" required><br>
  <input name="team_home" value="<?= $data['team_home'] ?>" required><br>
  <input name="score_home" type="number" value="<?= $data['score_home'] ?>" required><br>
  <input name="team_away" value="<?= $data['team_away'] ?>" required><br>
  <input name="score_away" type="number" value="<?= $data['score_away'] ?>" required><br>
  <button type="submit" name="submit">Update</button>
</form>

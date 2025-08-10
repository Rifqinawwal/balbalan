<?php
include 'auth.php';
include 'db.php';

if (isset($_POST['submit'])) {
    $home = $_POST['team_home'];
    $away = $_POST['team_away'];
    $sh = $_POST['score_home'];
    $sa = $_POST['score_away'];
    $date = $_POST['match_date'];

    mysqli_query($conn, "INSERT INTO matches VALUES(NULL, '$home', '$away', $sh, $sa, '$date')");
    header("Location: admin.php");
}
?>

<form method="post">
  <input name="match_date" type="date" required><br>
  <input name="team_home" placeholder="Home Team" required><br>
  <input name="score_home" type="number" required><br>
  <input name="team_away" placeholder="Away Team" required><br>
  <input name="score_away" type="number" required><br>
  <button type="submit" name="submit">Simpan</button>
</form>

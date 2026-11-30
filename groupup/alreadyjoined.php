<?php
session_start();
include('database.php');

$pstmt = mysqli_prepare($conn, "SELECT * FROM accts a, memlist m WHERE a.AID = m.AID and m.GID = ?");
mysqli_stmt_bind_param($pstmt, "i", $_SESSION['gid']);
mysqli_stmt_execute($pstmt);
$r = mysqli_stmt_get_result($pstmt);
$memgroup = mysqli_fetch_all($r, MYSQLI_ASSOC);
mysqli_stmt_close($pstmt);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $dstmt = mysqli_prepare($conn, "DELETE FROM memlist WHERE AID = ? AND GID = ?");
                mysqli_stmt_bind_param($dstmt, "ii", $_SESSION['aid'], $_SESSION['gid']);
                mysqli_stmt_execute($dstmt);
                mysqli_stmt_close($dstmt);
                header('Location: homepage.php');
                exit;
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <title>GroupUp! - Join Group</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Kavoon">
  <link rel='stylesheet' href='style.css'>
</head>

<nav class='navbar'>
  <div class='logo'><a href='homepage.php'>GroupUp!</a></div>
  <input type='text' class='search-bar' placeholder='Search Groups'>
  <ul class='nav-links'>
    <li><a href='profile.php'>Profile</a></li>
  </ul>
</nav>

<div>
                You've already joined the group! <br>
                members of group:
                <?php 
                                foreach($memgroup as $mg):
                                ?>
                                <?= htmlspecialchars((string)$mg["USERNAME"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>, 
                                <?= htmlspecialchars((string)$mg["FULLNAME"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> <br>
                                <?php endforeach; ?>

                <form method='post' action='alreadyjoined.php'><button class='btn-negative' type='submit'>Leave Group</button></form> <br> 
                <button class="btn"  type="button" onclick="window.location.href='homepage.php';">Return</button>
</div>
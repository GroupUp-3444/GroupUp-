<?php 
session_start();
include("scripts.php"); 
if(!isset($_SESSION['aid'])){
                header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GroupUp! - Create Group</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Kavoon">
  <link rel="stylesheet" href="style.css">
</head>

<nav class="navbar">
  <div class="logo"><a href="homepage.php">GroupUp!</a></div>
  <input type="text" class="search-bar" placeholder="Search Groups">
  <ul class="nav-links">
    <li><a href="profile.php">Profile</a></li>
  </ul>
</nav>

<body>
  <div>
    <h2>Create a study group</h2>
    <form method="post" action="scripts.php">
        <label for="description">Description</label> <br>
        <textarea id="description" name="description" required maxlength="1000"><?= escape_html($_POST['description'] ?? '') ?></textarea><br>
        <label for="location">Location</label><br>
        <input id="location" name="location" required maxlength="255" value="<?= escape_html($_POST['location'] ?? '') ?>"><br>
        <label for="daytime">Day and time</label><br>
        <!-- <input id="daytime" name="daytime" required maxlength="255" placeholder="Wednesday 4 PM" value="<?= escape_html($_POST['daytime'] ?? '') ?>"> -->
         <input
                type="datetime-local"
                id="daytime"
                name="daytime"
                value="<?= $now->format('Y-m-d H:i'); ?>"
                min="<?= $now->format('Y-m-d H:i'); ?>"
                max="<?= $then->format('Y-m-d H:i');?>" /><br>
        <label for="tags">Tags</label><br>
        <input id="tags" name="tags" required maxlength="1000" placeholder="Math, Calculus" value="<?= escape_html($_POST['tags'] ?? '') ?>"><br>
        <button type="submit">Create Group</button>
        <button class="btn-negative"  type="button" onclick="window.location.href='homepage.php';">Return</button>
    </form>
    </div>
</body>
</html>

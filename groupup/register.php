<?php 

session_start();

include("database.php");
$errors = [];
//register for account
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $email = trim((string)($_POST['email'] ?? ''));
                $fullname = trim((string)($_POST['fullname'] ?? ''));
                $username = trim((string)($_POST['username'] ?? ''));
                $password = trim((string)($_POST['password'] ?? ''));
                //hash the password
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($email === '' || $fullname === '' || $username === '' || $password === '') {
                                $errors[] = 'Please fill out all fields.';
                }

                $fstmt = mysqli_prepare($conn, 'SELECT aid FROM accts WHERE USERNAME = ? LIMIT 1');
                mysqli_stmt_bind_param($fstmt, 's', $username);
                mysqli_stmt_execute($fstmt);
                $result = mysqli_stmt_get_result($fstmt);
                if(mysqli_fetch_assoc($result)){
                                $errors[] = 'Username already taken, please use a diffent username';
                }
                mysqli_stmt_close($fstmt);

                if (!$errors) {
                                try {
                                                // Prepared statements keep submitted text separate from SQL.
                                                $stmt = mysqli_prepare($conn,
                                                                'INSERT INTO accts (EMAIL, FULLNAME, USERNAME, PASS_HASH) VALUES (?, ?, ?, ?)');
                                                                mysqli_stmt_bind_param($stmt, 'ssss', $email, $fullname, $username, $hash);
                                                                mysqli_stmt_execute($stmt);
                                                                mysqli_stmt_close($stmt);

                                                // Redirect to avoid creating duplicates when the page is refreshed.
                                                header('Location: homepage.php?created=1');
                                                exit;
                                } catch (mysqli_sql_exception $e) {
                                                error_log('GroupUp insert failed: ' . $e->getMessage());
                                                $errors[] = 'Could not register account, try again later.';
                                }
                }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GroupUp! - Homepage</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Kavoon">
  <link rel="stylesheet" href="style.css">
</head>

<nav class="navbar">
  <div class="logo"><a href="homepage.php">GroupUp!</a></div>
  <input type="text" class="search-bar" placeholder="Search Groups">
  <ul class="nav-links">
    <li><a href="#">Profile</a></li>
  </ul>
</nav>

<div>
                <form method="post" action="register.php">
                                <label for="email">Email:</label><br>
                                <input type="text" id="email" name="email" value="" required><br>

                                <label for="fullname">Full Name:</label><br>
                                <input type="text" id="fullname" name="fullname" required><br>

                                <label for="username">User Name:</label><br>
                                <input type="text" id="username" name="username" required><br>

                                <label for="password">Password:</label><br>
                                <input type="text" id="password" name="password" required><br>
                                <button type="submit">Register for Account</button>
                </form>
</div>
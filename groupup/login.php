<?php
session_start();
include("database.php");


$lerror = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $accountName = trim($_POST['username'] ?? '');
                $password = $_POST['password'] ?? '';

                if ($accountName === '' || $password === '') {
                                $lerror = 'Please enter both your account name and password.';
                } else {
                                try {
                                // Fetch the user's stored hash by username
                                                $stmt = mysqli_prepare($conn, 'SELECT aid, username, pass_hash FROM accts WHERE username = ? LIMIT 1');
                                                mysqli_stmt_bind_param($stmt, 's', $accountName);
                                                mysqli_stmt_execute($stmt);
                                
                                                $result = mysqli_stmt_get_result($stmt);
                                                $user = mysqli_fetch_assoc($result);
                                                // Verify the password against the stored hash
                                                if ($user && password_verify($password, $user['pass_hash'])) {
                                                                // Prevent session fixation attacks
                                                                session_regenerate_id(true);

                                                                // Retain username in the session
                                                                $_SESSION['username'] = $user['username'];
                                                                $_SESSION['aid'] = $user['aid'];
                                                                // Redirect to a protected page
                                                                header('Location: homepage.php');
                                                                exit;
                                                } else {
                                                                // Use a generic error message to prevent username enumeration
                                                                $lerror = 'Invalid account name or password.';
                                                }
                                } catch (PDOException $e) {
                                                error_log($e->getMessage());
                                                $lerror = 'A server error occurred. Please try again later.';
                                }
                }
                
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
    <li><a href='#'>Profile</a></li>
  </ul>
</nav>

<body>
                <?php if ($lerror !== ''): ?>
                <p style="color: red;"><?= htmlspecialchars($lerror, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <div>
                                <form method="POST" action="login.php">
                                                <label for="username">User Name:</label><br>
                                                <input type="text" id="username" name="username" required><br>
                                                
                                                <label for="password">Password:</label><br>
                                                <input type="text" id="password" name="password" required><br>
                                                <button type="submit">Log In</button>
                                                <button type="button" onclick="window.location.href='register.php';">Register For Account</button>
                                </form>
                </div>
</body>
</html>
<?php 
session_start();
include("database.php");

function escape_html($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if($_SESSION['username'] == ''){
                header('Location: login.php');
}
$user = [];
try{
                $stmt = mysqli_prepare($conn, "SELECT AID, USERNAME, FULLNAME FROM accts WHERE USERNAME=? LIMIT 1");
                mysqli_stmt_bind_param($stmt, 's', $_SESSION['username']);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $user = mysqli_fetch_assoc($result);
                $_SESSION['fullname'] = $user['FULLNAME'];
                $_SESSION['AID'] = $user['AID'];
                mysqli_stmt_close($stmt);
}catch(mysqli_sql_exception $e){
                error_log('GroupUp select failed: ' . $e->getMessage());
                $errors[] = 'Could not get account, try again later.';
}

$pstmt = mysqli_prepare($conn, "SELECT * FROM studygroups s, memlist m WHERE s.GID = m.GID and m.AID = ?");
mysqli_stmt_bind_param($pstmt, "i", $_SESSION['AID']);
mysqli_stmt_execute($pstmt);
$r = mysqli_stmt_get_result($pstmt);
$memgroup = mysqli_fetch_all($r, MYSQLI_ASSOC);
mysqli_stmt_close($pstmt);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
                session_destroy();
                header("Location: homepage.php");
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

<body>
                <div>
                                Welcome <?php echo $_SESSION['fullname']; ?><br>
                                joined groups:
                                <?php 
                                foreach($memgroup as $mg):
                                ?>
                                <button id="<?= $i; ?>" class="btn" type="button">
                                                <h3>Group #<?= escape_html($mg['GID']) ?></h3>
                                                <strong>Description:</strong> <?= escape_html($mg['DESCRIPT']) ?><br>
                                                <strong>Location:</strong> <?= escape_html($mg['LOCATION']) ?><br>
                                                <strong>Day/Time:</strong> <?= escape_html($mg['DAYTME']) ?><br>
                                                <strong>Tags:</strong> <?= escape_html($mg['TAGS']) ?><br>
                                </button>
                                <?php endforeach; ?>
                                <form method="post" action="profile.php">
                                <button class='btn-negative' type='submit'>Log Out</button>
                                </form>
                </div>
</body>
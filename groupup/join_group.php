<?php 
session_start();
include('database.php');
$lerror = [];
$gid = (int)($_GET['gn'] ?? 0);

if($gid > 0){
                $_SESSION['gid'] = $gid;
}

if(!isset($_SESSION['aid'])){
                header("Location: login.php");
}

$pstmt = mysqli_prepare($conn, "SELECT * FROM accts a, memlist m WHERE a.AID = m.AID and m.GID = ?");
mysqli_stmt_bind_param($pstmt, "i", $_SESSION['gid']);
mysqli_stmt_execute($pstmt);
$r = mysqli_stmt_get_result($pstmt);
$memgroup = mysqli_fetch_all($r, MYSQLI_ASSOC);
mysqli_stmt_close($pstmt);

foreach($memgroup as $mg){
                if($_SESSION['aid'] === $mg['AID']){
                                header("Location: alreadyjoined.php");
                }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!isset($gid, $_SESSION['aid'])) {
                                $lerror = "Missing Group ID or User Session ID.";
                } else {
                                try{                
                                                $tstmt = mysqli_prepare($conn, 'INSERT INTO memlist (gid, aid) VALUES (?,?)');
                                                mysqli_stmt_bind_param($tstmt, 'ii', $_SESSION['gid'], $_SESSION['aid']);
                                                mysqli_stmt_execute($tstmt);
                                                mysqli_stmt_close($tstmt);
                                                header("Location: homepage.php");
                                                exit;
                                }catch(mysqli_sql_exception $e){
                                                error_log('GroupUp insert failed: ' . $e->getMessage());
                                                $lerror = $e->getMessage();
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
    <li><a href='profile.php'>Profile</a></li>
  </ul>
</nav>

<body>
                <div>
                                <div id='main-page'>
                                                error getting the group
                                                <?php 
                                                echo $gid;
                                                echo $_SESSION['aid'];
                                                ?>
                                </div>
                                members list:
                                <?php 
                                foreach($memgroup as $mg):
                                ?>
                                <?= htmlspecialchars((string)$mg["USERNAME"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>, 
                                <?= htmlspecialchars((string)$mg["FULLNAME"], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> <br>
                                <?php endforeach; ?>
                                <form method='post' action='join_group.php'><button class='btn' type='submit'>Join</button></form> <br> 
                                <button id='negativebutton' class='btn-negative' type='button'>Return</button>
                </div>
</body>
</html>

<script>
                const page = document.getElementById('main-page');
                var pagechange = localStorage.getItem('htmlstore');
                console.log(pagechange);
                page.innerHTML = "<h2>Join a study group?</h2>" + pagechange + "";

                document.addEventListener('click', function (event){
                                if (event.target && event.target.closest('#negativebutton')) {
                                                localStorage.clear();
                                                window.location.href='homepage.php';
                                }
                });
</script>
<?php 
session_start();
include("scripts.php");
include("database.php");
$_SESSION['groups'] = $groups;

$search = trim((string) ($_GET['q'] ?? ''));

if($search !== ''){
                try{
                                // Search description, location and subject tags. LIKE matches partial text.
                                $pattern = '%' . $search . '%';
                                $statement = mysqli_prepare($conn,
                                'SELECT GID, DESCRIPT, LOCATION, DAYTME, TAGS FROM studygroups
                                WHERE DESCRIPT LIKE ? OR LOCATION LIKE ? OR TAGS LIKE ?
                                ORDER BY DAYTME ASC, GID DESC'
                                );
                                mysqli_stmt_bind_param($statement, 'sss', $pattern, $pattern, $pattern);
                                mysqli_stmt_execute($statement);
                                $result = mysqli_stmt_get_result($statement);
                                $groups = mysqli_fetch_all($result, MYSQLI_ASSOC);
                                mysqli_stmt_close($statement);
                }catch (mysqli_sql_exception $exception) {
                                error_log('GroupUp search error: ' . $exception->getMessage());
                                $error = 'Unable to load study groups. Please check the database connection.';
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
  <form style="display: contents;" action="homepage.php" method="GET">
                <input type="text" class="search-bar" name="q" placeholder="Search Groups">
  </form>
  <ul class="nav-links">
    <li><a href="profile.php">Profile</a></li>
  </ul>
</nav>

<body>
                <div id="left-banner" class="container">
                <h2>Available study groups (<?= count($groups) ?>)</h2>
                                <?php if (!$groups): ?>
                                No groups to display yet.<br>
                                <?php endif; ?>
                                <?php 
                                $i = 0;
                                foreach ($groups as $group): ?>
                                <button id="<?= $i; ?>" class="btn" type="button">
                                                <h3>Group #<?= escape_html($group['GID']) ?></h3>
                                                <strong>Description:</strong> <?= escape_html($group['DESCRIPT']) ?><br>
                                                <strong>Location:</strong> <?= escape_html($group['LOCATION']) ?><br>
                                                <strong>Day/Time:</strong> <?= escape_html($group['DAYTME']) ?><br>
                                                <strong>Tags:</strong> <?= escape_html($group['TAGS']) ?><br>
                                </button>
                                <?php 
                                $i++;
                                endforeach; ?>
                                <button type="button" onclick="window.location.href='create_group.php';">Create Group</button>
                </div>
                <div id="right-banner" class="container right">
                </div>
</body>
</html>

<script>
                const container = document.getElementById("left-banner");
                const rb = document.getElementById("right-banner");
                rb.textContent = "Welcome! Please Click a Group on the Left!";
                var rbt = "";

                container.addEventListener('click', function (event) {
                                // Check if the clicked element is a button
                                if (event.target && event.target.closest('button')) {
                                                console.log('Button clicked:', event.target.textContent);
                                                rbt = event.target.innerHTML;
                                                rb.innerHTML = rbt + "<button type='button'>Join Group</button>";
                                }
                });

                rb.addEventListener('click', function (event){
                                if (event.target && event.target.closest('button')) {
                                                localStorage.setItem("htmlstore",rbt);
                                                console.log(rbt);
                                                var num = rbt.substring(rbt.indexOf("Group") + 7, rbt.indexOf("Group") + 9);
                                                window.location.href='join_group.php?gn=' + encodeURIComponent(num);
                                }
                }

                );
</script>
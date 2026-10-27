<?php 
include("scripts.php")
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

                                <?php if ($selected_group): ?>
                                <h2>Selected group #<?= escape_html($selected_group['GID']) ?></h2>
                                <?= escape_html($selected_group['DESCRIPT']) ?> — <?= escape_html($selected_group['LOCATION']) ?><br>
                                <?= escape_html($selected_group['DAYTME']) ?> | <?= escape_html($selected_group['TAGS']) ?><br>
                                <?php endif; ?>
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
                                                window.location.href='join_group.php';
                                }
                }

                );
</script>
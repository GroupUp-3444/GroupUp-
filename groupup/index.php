<?php
include("scripts.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GroupUp! - Study Groups</title>
   
    <!-- Link your external CSS file here -->
    <link rel="stylesheet" href="style.css">
</head>

<nav class="navbar">
  <div class="logo"><a href="#">BrandLogo</a></div>
  <ul class="nav-links">
    <li><a href="#" class="active">Home</a></li>
    <li><a href="#">Services</a></li>
    <li><a href="#">Portfolio</a></li>
    <li><a href="#">About</a></li>
    <li><a href="#">Contact</a></li>
  </ul>
</nav>



<body>
    <h1>GroupUp!</h1>
    <p>Find a study group or create a new one.</p>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= escape_html($error) ?></p>
    <?php endforeach; ?>
    <?php if ($success): ?>
        <p class="success"><?= escape_html($success) ?></p>
    <?php endif; ?>

    <div>
    <h2>Create a study group</h2>
    <form method="post" action="index.php">
        <label for="description">Description</label>
        <textarea id="description" name="description" required maxlength="1000"><?= escape_html($_POST['description'] ?? '') ?></textarea>
        <label for="location">Location</label>
        <input id="location" name="location" required maxlength="255" value="<?= escape_html($_POST['location'] ?? '') ?>">
        <label for="daytime">Day and time</label>
        <!-- <input id="daytime" name="daytime" required maxlength="255" placeholder="Wednesday 4 PM" value="<?= escape_html($_POST['daytime'] ?? '') ?>"> -->
         <input
                type="datetime-local"
                id="daytime"
                name="daytime"
                value="<?= $now->format('Y-m-d H:i'); ?>"
                min="<?= $now->format('Y-m-d H:i'); ?>"
                max="<?= $then->format('Y-m-d H:i');?>" />
        <label for="tags">Tags</label>
        <input id="tags" name="tags" required maxlength="1000" placeholder="Math, Calculus" value="<?= escape_html($_POST['tags'] ?? '') ?>">
        <button type="submit">Create Group</button>
    </form>
    </div>

    <h2>Available study groups (<?= count($groups) ?>)</h2>
    <?php if (!$groups): ?>
        <p>No groups to display yet.</p>
    <?php endif; ?>
    <?php foreach ($groups as $group): ?>
        <button class="group">
            <h3>Group #<?= escape_html($group['GID']) ?></h3>
            <p><strong>Description:</strong> <?= escape_html($group['DESCRIPT']) ?></p>
            <p><strong>Location:</strong> <?= escape_html($group['LOCATION']) ?></p>
            <p><strong>Day/Time:</strong> <?= escape_html($group['DAYTME']) ?></p>
            <p><strong>Tags:</strong> <?= escape_html($group['TAGS']) ?></p>
            <a href="?gid=<?= urlencode((string)$group['GID']) ?>">View group by ID</a>
        </div>
    <?php endforeach; ?>

    <?php if ($selected_group): ?>
        <h2>Selected group #<?= escape_html($selected_group['GID']) ?></h2>
        <p><?= escape_html($selected_group['DESCRIPT']) ?> — <?= escape_html($selected_group['LOCATION']) ?></p>
        <p><?= escape_html($selected_group['DAYTME']) ?> | <?= escape_html($selected_group['TAGS']) ?></p>
    <?php endif; ?>
</body>
</html>
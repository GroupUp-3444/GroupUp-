<?php include('scripts.php'); 
$keys = array_keys($groups)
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
  <div id='main-page'>
                error getting the group
    </div>
</body>
</html>

<script>
                const page = document.getElementById('main-page');
                var pagechange = localStorage.getItem('htmlstore');
                page.innerHTML = "<h2>Join a study group?</h2>" + pagechange + "<button class='btn' type='button'>Join</button> <br> <button id='negativebutton' class='btn-negative'  type='button'>Return</button>";

                page.addEventListener('click', function (event){
                                if (event.target && event.target.closest('negativebutton')) {
                                                localStorage.clear();
                                                window.location.href='homepage.php';
                                }
                });

                page.addEventListener('click', function (event){
                                if (event.target && event.target.closest('button')) {
                                                localStorage.clear();
                                                window.location.href='homepage.php';
                                }
                });
</script>
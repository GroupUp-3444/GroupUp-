<?php
// GroupUp! - view and create study groups.
// Connect to the database and work with the studygroups table.
require_once __DIR__ . '/database.php';

// Escape database/user text before displaying it in HTML.
function escape_html($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


                // Create a new date object for "now" with a specific timezone
$now = new DateTimeImmutable('now', new DateTimeZone('America/New_York'));

                // Format to: YYYY-MM-DD HH:MM:SS (e.g., 2026-10-13 16:30:00)
$then = $now->modify('+14 days');


$errors = [];
$success = '';
$groups = [];
$selected_group = null;

// Handle a new group submitted by the form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = trim((string)($_POST['description'] ?? ''));
    $location = trim((string)($_POST['location'] ?? ''));
    $rawday = $_POST['daytime'];
    $tags = trim((string)($_POST['tags'] ?? ''));

    if (!empty($rawday)) {
        // 2. Convert it into a PHP DateTime object safely
        $daytime = new DateTime($rawday);

        // 3. Format it for a standard MySQL DATETIME column (YYYY-MM-DD HH:mm:ss)s
        $mysql_dayt = $daytime->format('Y-m-d H:i:s');

        echo "Raw HTML value received: " . htmlspecialchars($rawday) . "<br>";
        echo "Ready for MySQL Database: " . $mysql_dayt;
    } else {
        $errors[] = "No date was selected.";
    }

    if ($description === '' || $location === '' || $tags === '') {
        $errors[] = 'Please fill out all fields.';
    }
    if (mb_strlen($description) > 1000 || mb_strlen($location) > 255 || mb_strlen($tags) > 1000) {
        $errors[] = 'One or more fields are too long.';
    }

    if (!$errors) {
        try {
            // Prepared statements keep submitted text separate from SQL.
            $stmt = mysqli_prepare($conn,
                'INSERT INTO studygroups (DESCRIPT, LOCATION, DAYTME, TAGS) VALUES (?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'ssss', $description, $location, $mysql_dayt, $tags);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            // Redirect to avoid creating duplicates when the page is refreshed.
            header('Location: homepage.php?created=1');
            exit;
        } catch (mysqli_sql_exception $e) {
            error_log('GroupUp insert failed: ' . $e->getMessage());
            $errors[] = 'Could not save the study group. Check the table structure and database connection.';
        }
    }
}

if (isset($_GET['created']) && $_GET['created'] === '1') {
    $success = 'Study group created successfully!';
}

try {
    // Get all study groups from the database.
    $result = mysqli_query($conn,
        'SELECT GID, DESCRIPT, LOCATION, DAYTME, TAGS FROM studygroups ORDER BY GID DESC');
    $groups = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);

    // Get one study group by its ID if an ID was provided.
    $group_id = filter_input(INPUT_GET, 'gid', FILTER_VALIDATE_INT);
    if ($group_id !== null && $group_id !== false && $group_id > 0) {
        $stmt = mysqli_prepare($conn,
            'SELECT GID, DESCRIPT, LOCATION, DAYTME, TAGS FROM studygroups WHERE GID = ?');
        mysqli_stmt_bind_param($stmt, 'i', $group_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $selected_group = mysqli_fetch_assoc($result) ?: null;
        mysqli_stmt_close($stmt);
    }
} catch (mysqli_sql_exception $e) {
    error_log('GroupUp select failed: ' . $e->getMessage());
    $errors[] = 'Could not load study groups. Check that the studygroups table exists.';
}

mysqli_close($conn);
?>
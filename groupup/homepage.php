<?php
// GroupUp! search page (compatible with the existing studygroups table).
// Replace ONLY homepage.php; do not replace Caleb's scripts.php or database.php.
require_once __DIR__ . '/database.php';

function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$search = trim((string) ($_GET['q'] ?? ''));
$groups = [];
$selected = null;
$error = '';

try {
    // Use parameterized SQL: the user's search stays data, not SQL code.
    if ($search === '') {
        $result = mysqli_query($conn,
            'SELECT GID, DESCRIPT, LOCATION, DAYTME, TAGS FROM studygroups ORDER BY DAYTME ASC, GID DESC'
        );
        $groups = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_free_result($result);
    } else {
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
    }

    $selectedId = filter_input(INPUT_GET, 'gid', FILTER_VALIDATE_INT);
    if ($selectedId && $selectedId > 0) {
        // Only show a selected group if it's in the current search results.
        foreach ($groups as $group) {
            if ((int) $group['GID'] === $selectedId) {
                $selected = $group;
                break;
            }
        }
    }
    if (!$selected && $groups) {
        $selected = $groups[0];
    }
} catch (mysqli_sql_exception $exception) {
    error_log('GroupUp search error: ' . $exception->getMessage());
    $error = 'Unable to load study groups. Please check the database connection.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GroupUp! — Find Study Groups</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Kavoon&family=JetBrains+Mono:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="style.css">
    <style>
/* Search page only: overrides legacy global div/button rules without modifying other pages. */
body.search-page-body { background:#655AC3; margin:0; padding:0; font-family:'JetBrains Mono',monospace; font-size:16px; font-weight:600; color:#151515; }
.search-page-body *, .search-page-body *::before, .search-page-body *::after { box-sizing:border-box; }
.search-topbar { min-height:115px; padding:22px 3.5%; display:flex; align-items:center; gap:24px; background:#FFE5B4; }
.search-brand { font-family:Kavoon,cursive; font-size:30px; color:#6428AD; text-decoration:none; white-space:nowrap; }
.search-form { display:flex; align-items:center; flex:1; gap:10px; margin:0; }
.search-page-body .search-form .search-bar { min-width:0; max-width:none; flex:1; width:auto; height:54px; border:0; border-radius:30px; background:white; padding:10px 20px; font-size:16px; }
.search-page-body .search-submit, .search-page-body .search-join-button, .search-page-body .search-create-button { display:inline-block; background:#FFF9CF; padding:14px 19px; border:0; border-radius:30px; text-decoration:none; font:700 16px 'JetBrains Mono',monospace; color:#111; cursor:pointer; text-align:center; }
.search-page-body .search-submit { margin:0; }
.search-profile-link, .clear-search { color:#111; text-decoration:none; font-size:14px; white-space:nowrap; }
.visually-hidden {position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;}
.search-shell { display:grid; grid-template-columns:minmax(300px,1.65fr) minmax(270px,1fr); gap:32px; max-width:1320px; padding:35px 30px; margin:0 auto; align-items:start; }
.search-shell div, .search-shell section, .search-shell aside { max-width:none; margin:0; }
.search-shell .search-results-panel, .search-shell .search-details-panel { padding:28px; border-radius:32px; background:#FFE5B4; }
.search-shell h1 {font-size:25px;margin:0 0 8px;line-height:1.25;}
.search-shell h2 {font-size:23px;margin:0 0 18px;}
.search-shell .result-count {font-size:14px;margin:0 0 19px;}
.search-shell .search-result-list {display:flex;flex-direction:column;gap:15px;}
.search-shell .search-group-card {display:flex;align-items:center;gap:17px;min-height:105px;border-radius:25px;padding:18px;background:#FFF9CF;border:3px solid transparent;color:#111;text-decoration:none;}
.search-shell .search-group-card.is-selected {border-color:#FFDD00;}
.search-shell .search-group-avatar, .search-shell .search-detail-avatar {display:block;flex-shrink:0;background:#fff;border-radius:50%;width:66px;height:66px;}
.search-shell .search-group-copy {display:flex;flex-direction:column;gap:3px;font-size:13px;overflow-wrap:anywhere;}
.search-shell .search-group-copy strong {font-size:18px;}
.search-page-body .search-create-button {display:block;width:100%;margin-top:20px;}
.search-shell .search-details-panel {position:sticky;top:25px;min-height:420px;}
.search-shell .search-detail-avatar {height:125px;width:125px;margin:14px auto 25px;}
.search-shell .search-details-panel p {margin:11px 0;overflow-wrap:anywhere;}
.search-page-body .search-join-button {display:block;margin-top:26px;}
.search-shell .empty-search,.search-shell .search-alert {padding:15px;border-radius:14px;background:#FFF9CF;}
.search-shell .search-alert {background:#FFB0B0;}
@media (max-width:850px) { .search-topbar {flex-wrap:wrap;} .search-form {order:3;width:100%;flex-basis:100%;} .search-shell{grid-template-columns:1fr;padding:20px 12px;} .search-shell .search-details-panel{position:static;} }
@media (max-width:430px) { .search-page-body .search-form .search-bar {font-size:13px;} .search-topbar {padding:15px;} .search-shell .search-results-panel,.search-shell .search-details-panel {padding:18px;} }

<?php
session_start();
require_once "pdo.php";
require_once "util.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MLLE ZEHAF TAWBA - Profile Database</title>
    <link rel="stylesheet" 
          href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css"
          integrity="sha384-1q8mTJOASx8j1Au+a5WDVnPi2lkFfwwEAa8hDDdjZlpLegxhjVME1fgjWPGmkzs7"
          crossorigin="anonymous">
    <link rel="stylesheet"
          href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap-theme.min.css"
          integrity="sha384-fLW2N01lMqjakBkx3l/M9EahuwpSfeNvV63J5ezn3uZzapT0u7EYsXMjQV+0En5r"
          crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.2.1.js"
            integrity="sha256-DZAnKJ/6XZ9si04Hgrsxu/8s717jcIzLy3oi35EouyE="
            crossorigin="anonymous"></script>
</head>
<body>
<div class="container">
    <h1>Profile Database</h1>

    <?php
    // Show flash messages
    flashMessages();

    if (isset($_SESSION['name'])) {
        echo "<p>Logged in as " . htmlentities($_SESSION['name']) . "</p>";
        echo '<p><a href="add.php">Add New Entry</a> | <a href="logout.php">Logout</a></p>';
    } else {
        echo '<p><a href="login.php">Please log in</a></p>';
    }

    // Fetch profiles
    $stmt = $pdo->query("SELECT profile_id, first_name, last_name, headline FROM profile ORDER BY last_name, first_name");

    echo '<table class="table table-bordered">' . "\n";
    echo "<tr><th>Name</th><th>Headline</th><th>Action</th></tr>\n";

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr><td>";
        echo '<a href="view.php?profile_id=' . $row['profile_id'] . '">';
        echo htmlentities($row['first_name'] . ' ' . $row['last_name']);
        echo '</a>';
        echo "</td><td>";
        echo htmlentities($row['headline']);
        echo "</td><td>";
        if (isset($_SESSION['name'])) {
            echo '<a href="edit.php?profile_id=' . $row['profile_id'] . '">Edit</a> / ';
            echo '<a href="delete.php?profile_id=' . $row['profile_id'] . '">Delete</a>';
        }
        echo "</td></tr>\n";
    }

    echo "</table>\n";
    ?>
</div>
</body>
</html>

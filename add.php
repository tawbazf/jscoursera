<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "pdo.php";
require_once "util.php";
checkLogin();
if (isset($_POST['first_name'])) {
    // Validate profile fields
    if (
        strlen($_POST['first_name']) < 1 ||
        strlen($_POST['last_name']) < 1 ||
        strlen($_POST['email']) < 1 ||
        strlen($_POST['headline']) < 1 ||
        strlen($_POST['summary']) < 1
    ) {
        $_SESSION['error'] = "All fields are required";
        header("Location: add.php");
        return;
    }
    if (strpos($_POST['email'], '@') === false) {
        $_SESSION['error'] = "Email address must contain @";
        header("Location: add.php");
        return;
    }
   
    // Insert profile
    $stmt = $pdo->prepare(
        "INSERT INTO profile
         (user_id, first_name, last_name, email, headline, summary)
         VALUES (:uid, :fn, :ln, :em, :he, :su)"
    );
    $stmt->execute(array(
        ':uid' => $_SESSION['user_id'],
        ':fn' => $_POST['first_name'],
        ':ln' => $_POST['last_name'],
        ':em' => $_POST['email'],
        ':he' => $_POST['headline'],
        ':su' => $_POST['summary']
    ));
   if ($stmt->rowCount() == 0) {
    $_SESSION['error'] = "Insert failed - no row added";
    header("Location: add.php");
    return;
}
$profile_id = $pdo->lastInsertId();
    // Insert positions
       // Insert education entries
    $edu_rank = 1;
    for ($i = 1; $i <= 9; $i++) {
        if (!isset($_POST['edu_year'.$i]) || !isset($_POST['edu_school'.$i])) continue;
        $year = trim($_POST['edu_year'.$i]);
        $school = trim($_POST['edu_school'.$i]);
        if (strlen($year) == 0 || strlen($school) == 0) continue;
        // Lookup institution
        $stmt = $pdo->prepare("SELECT institution_id FROM Institution WHERE name = :name");
        $stmt->execute(array(':name' => $school));
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $institution_id = $row['institution_id'];
        } else {
            // Insert new institution
            $stmt = $pdo->prepare("INSERT INTO Institution (name) VALUES (:name)");
            $stmt->execute(array(':name' => $school));
            $institution_id = $pdo->lastInsertId();
        }
        // Insert into Education
    }
    $_SESSION['success'] = "Record added";
    header("Location: index.php");
    return;
}
?>
<!DOCTYPE html>
<html>
<head>
<?php require_once "head.php"; ?>
<title>Add Profile</title>
<script src="https://code.jquery.com/jquery-3.2.1.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/ui-lightness/jquery-ui.css">
<script>
let countPos = 0;
let countEdu = 1;
function addPosition() {
    if (countPos >= 9) { alert("Maximum of nine positions allowed"); return; }
    countPos++;
    $('#position_fields').append(
        '<div id="position'+countPos+'"> \
        <p>Year: <input type="text" name="year'+countPos+'"> \
        <input type="button" value="-" onclick="$(\'#position'+countPos+'\').remove();return false;"></p> \
        <textarea name="desc'+countPos+'" rows="8" cols="80"></textarea> \
        </div>'
    );
}
function addEducation() {
    if (countEdu >= 9) { alert("Maximum of nine education entries allowed"); return; }
    countEdu++;
    $('#education_fields').append(
        '<div id="education'+countEdu+'"> \
        <p>Year: <input type="text" name="edu_year'+countEdu+'"> \
        School: <input type="text" size="80" name="edu_school'+countEdu+'" class="school"> \
        <input type="button" value="-" onclick="$(\'#education'+countEdu+'\').remove();return false;"></p> \
        </div>'
    );
    $('.school').autocomplete({ source: "school.php" });
}
$(document).ready(function() {
    $('.school').autocomplete({ source: "school.php" });
});
</script>
</head>
<body>
<h1>Add Profile</h1>
<?php flashMessages(); ?>
<form method="post">
<p>First Name: <input type="text" name="first_name"></p>
<p>Last Name: <input type="text" name="last_name"></p>
<p>Email: <input type="text" name="email"></p>
<p>Headline:<br><input type="text" name="headline"></p>
<p>Summary:<br><textarea name="summary"></textarea></p>
<p>Position: <input type="button" value="+" onclick="addPosition();"></p>
<div id="position_fields"></div>
<p>Education: <input type="button" value="+" onclick="addEducation();"></p>
<div id="education_fields">
    <div id="education1">
        <p>Year: <input type="text" name="edu_year1">
        School: <input type="text" size="80" name="edu_school1" class="school"></p>
    </div>
</div>
<p><input type="submit" value="Add">
<a href="index.php">Cancel</a></p>
</form>
</body>
</html>
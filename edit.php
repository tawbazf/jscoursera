<?php
require_once "pdo.php";
require_once "util.php";
checkLogin();

if (!isset($_GET['profile_id'])) die("ACCESS DENIED");

// Load profile
$stmt = $pdo->prepare(
    "SELECT * FROM Profile WHERE profile_id = :pid AND user_id = :uid"
);
$stmt->execute(array(
    ':pid' => $_GET['profile_id'],
    ':uid' => $_SESSION['user_id']
));
$profile = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$profile) die("ACCESS DENIED");

// Load positions
$stmt = $pdo->prepare("SELECT * FROM Position WHERE profile_id = :pid ORDER BY rank");
$stmt->execute(array(':pid' => $_GET['profile_id']));
$positions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Load education
$stmt = $pdo->prepare(
    "SELECT Education.rank, Education.year, Institution.name AS school 
     FROM Education JOIN Institution 
     ON Education.institution_id = Institution.institution_id 
     WHERE profile_id = :pid ORDER BY Education.rank"
);
$stmt->execute(array(':pid' => $_GET['profile_id']));
$educations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle Save
if (isset($_POST['first_name'])) {

    // Validate profile
    if (
        strlen($_POST['first_name']) < 1 ||
        strlen($_POST['last_name']) < 1 ||
        strlen($_POST['email']) < 1 ||
        strlen($_POST['headline']) < 1 ||
        strlen($_POST['summary']) < 1
    ) {
        $_SESSION['error'] = "All fields are required";
        header("Location: edit.php?profile_id=".$_POST['profile_id']);
        return;
    }

    if (strpos($_POST['email'], '@') === false) {
        $_SESSION['error'] = "Email address must contain @";
        header("Location: edit.php?profile_id=".$_POST['profile_id']);
        return;
    }

    $pos = validatePos();
    if ($pos !== true) {
        $_SESSION['error'] = $pos;
        header("Location: edit.php?profile_id=".$_POST['profile_id']);
        return;
    }

    $edu_valid = validateEdu();
    if ($edu_valid !== true) {
        $_SESSION['error'] = $edu_valid;
        header("Location: edit.php?profile_id=".$_POST['profile_id']);
        return;
    }

    // Update profile
    $stmt = $pdo->prepare(
        "UPDATE Profile SET first_name=:fn,last_name=:ln,email=:em,headline=:he,summary=:su 
         WHERE profile_id=:pid AND user_id=:uid"
    );
    $stmt->execute(array(
        ':fn'=>$_POST['first_name'],
        ':ln'=>$_POST['last_name'],
        ':em'=>$_POST['email'],
        ':he'=>$_POST['headline'],
        ':su'=>$_POST['summary'],
        ':pid'=>$_POST['profile_id'],
        ':uid'=>$_SESSION['user_id']
    ));

    // Delete old positions & education
    $stmt = $pdo->prepare("DELETE FROM Position WHERE profile_id = :pid");
    $stmt->execute(array(':pid'=>$_POST['profile_id']));
    $stmt = $pdo->prepare("DELETE FROM Education WHERE profile_id = :pid");
    $stmt->execute(array(':pid'=>$_POST['profile_id']));

    // Insert positions
    $rank = 1;
    for ($i=1; $i<=9; $i++) {
        if (!isset($_POST['year'.$i]) || !isset($_POST['desc'.$i])) continue;
        if (strlen($_POST['year'.$i]) == 0 || strlen($_POST['desc'.$i]) == 0) continue;
        $stmt = $pdo->prepare(
            "INSERT INTO Position (profile_id, rank, year, description)
             VALUES (:pid, :rank, :year, :desc)"
        );
        $stmt->execute(array(
            ':pid'=>$_POST['profile_id'],
            ':rank'=>$rank,
            ':year'=>$_POST['year'.$i],
            ':desc'=>$_POST['desc'.$i]
        ));
        $rank++;
    }

    // Insert education
    $edu_rank = 1;
    for ($i=1; $i<=9; $i++) {
        if (!isset($_POST['edu_year'.$i]) || !isset($_POST['edu_school'.$i])) continue;
        $year = trim($_POST['edu_year'.$i]);
        $school = trim($_POST['edu_school'.$i]);
        if (strlen($year) == 0 || strlen($school) == 0) continue;

        $stmt = $pdo->prepare("SELECT institution_id FROM Institution WHERE name=:name");
        $stmt->execute(array(':name'=>$school));
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $institution_id = $row['institution_id'];
        } else {
            $stmt = $pdo->prepare("INSERT INTO Institution (name) VALUES (:name)");
            $stmt->execute(array(':name'=>$school));
            $institution_id = $pdo->lastInsertId();
        }

        $stmt = $pdo->prepare(
            "INSERT INTO Education (profile_id, institution_id, rank, year)
             VALUES (:pid, :iid, :rank, :year)"
        );
        $stmt->execute(array(
            ':pid'=>$_POST['profile_id'],
            ':iid'=>$institution_id,
            ':rank'=>$edu_rank,
            ':year'=>$year
        ));
        $edu_rank++;
    }

    $_SESSION['success']="Profile updated";
    header("Location: index.php");
    return;
}
?>
<!DOCTYPE html>
<html>
<head>
<?php require_once "head.php"; ?>
<title>Edit Profile</title>
<script src="https://code.jquery.com/jquery-3.2.1.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/ui-lightness/jquery-ui.css">

<script>
let countPos = <?= count($positions) ?>;
let countEdu = <?= count($educations) ?>;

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
<h1>Edit Profile</h1>
<?php flashMessages(); ?>
<form method="post">
<input type="hidden" name="profile_id" value="<?= htmlentities($profile['profile_id']) ?>">

<p>First Name: <input type="text" name="first_name" value="<?= htmlentities($profile['first_name']) ?>"></p>
<p>Last Name: <input type="text" name="last_name" value="<?= htmlentities($profile['last_name']) ?>"></p>
<p>Email: <input type="text" name="email" value="<?= htmlentities($profile['email']) ?>"></p>
<p>Headline:<br><input type="text" name="headline" value="<?= htmlentities($profile['headline']) ?>"></p>
<p>Summary:<br><textarea name="summary"><?= htmlentities($profile['summary']) ?></textarea></p>

<p>Position: <input type="button" value="+" onclick="addPosition();"></p>
<div id="position_fields">
<?php
$posCount = 0;
foreach ($positions as $pos) {
    $posCount++;
    echo('<div id="position'.$posCount.'">');
    echo('<p>Year: <input type="text" name="year'.$posCount.'" value="'.htmlentities($pos['year']).'"> ');
    echo('<input type="button" value="-" onclick="$(\'#position'.$posCount.'\').remove();return false;"></p>');
    echo('<textarea name="desc'.$posCount.'" rows="8" cols="80">'.htmlentities($pos['description']).'</textarea>');
    echo('</div>');
}
?>
</div>

<p>Education: <input type="button" value="+" onclick="addEducation();"></p>
<div id="education_fields">
<?php
$eduCount = 0;
foreach ($educations as $edu) {
    $eduCount++;
    echo('<div id="education'.$eduCount.'">');
    echo('<p>Year: <input type="text" name="edu_year'.$eduCount.'" value="'.htmlentities($edu['year']).'"> ');
    echo('School: <input type="text" size="80" name="edu_school'.$eduCount.'" class="school" value="'.htmlentities($edu['school']).'">');
    echo('<input type="button" value="-" onclick="$(\'#education'.$eduCount.'\').remove();return false;"></p>');
    echo('</div>');
}
?>
</div>

<p><input type="submit" value="Save">
<a href="index.php">Cancel</a></p>
</form>
</body>
</html>
